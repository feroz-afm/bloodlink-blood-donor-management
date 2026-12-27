"""BloodLink end-to-end test: registers, logs in, and runs every CRUD and permission flow.

Run the app first, then:   python tests/flow_test.py http://localhost/bloodlink/
(or for the built-in server: python tests/flow_test.py http://127.0.0.1:8000/)
Use a fresh database: the test creates and deletes its own user.
"""
import urllib.request, urllib.parse, http.cookiejar, re, sys
B=(sys.argv[1] if len(sys.argv)>1 else 'http://127.0.0.1:8000/').rstrip('/')+'/'
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self,*a,**k): return None
def client():
    cj=http.cookiejar.CookieJar()
    op=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj),NoRedirect)
    def req(path,data=None,follow=True):
        d=urllib.parse.urlencode(data).encode() if data is not None else None
        try: r=op.open(B+path,d); code=r.status; body=r.read().decode(); loc=None
        except urllib.error.HTTPError as e: code=e.code; body=e.read().decode(); loc=e.headers.get('Location')
        if follow and loc:
            loc=urllib.parse.urljoin(B+path,loc)[len(B):]
            return req(loc,None,True)+(code,)
        return code,body,loc
    return req
def tok(html): return re.search(r'name="csrf" value="([0-9a-f]+)"',html).group(1)
ok=0;bad=0
def check(cond,label):
    global ok,bad
    print(('PASS ' if cond else 'FAIL ')+label); ok+=cond; bad+=(not cond)

A=client(); R=client()
c,h,_=A('register.php')[:3]
c,h,*_=A('register.php',{'csrf':tok(h),'name':'Test User','email':'test@pub.edu','phone':'01799999999','blood_group':'O+','district':'Bogura','is_donor':'1','password':'secret12','password_confirm':'secret12'})
check('Hello, Test User' in h,'register logs in and shows dashboard')
c,h,*_=R('register.php'); c,h,*_=R('register.php',{'csrf':tok(h),'name':'Dup','email':'test@pub.edu','phone':'01799999998','blood_group':'A+','district':'Dhaka','password':'secret12','password_confirm':'secret12'})
check('already exists' in h,'duplicate email rejected')
c,h,*_=R('register.php',{'csrf':tok(h),'name':'X','email':'bad','phone':'123','blood_group':'Z','district':'Mars','password':'1','password_confirm':'2'})
check(h.count('class="err"')>=6,'register validation errors shown')
c,h,*_=R('login.php'); c,h,*_=R('login.php',{'csrf':tok(h),'email':'rahim@example.com','password':'wrong'})
check('Wrong email or password' in h,'wrong password rejected')
c,h,*_=R('login.php',{'csrf':tok(h),'email':'rahim@example.com','password':'password123'})
check('Hello, Rahim Uddin' in h,'demo login works')
# CREATE
c,h,*_=A('request_form.php')
c,h,*_=A('request_form.php',{'csrf':tok(h),'patient_name':'Kamal','blood_group':'O+','bags':'2','hospital':'TMSS Medical College','district':'Bogura','needed_date':'2027-02-01','contact_phone':'01799999999','note':'Urgent'})
m=re.search(r'request_form\.php\?id=(\d+)',h); rid=m.group(1) if m else None
check(rid and 'Kamal' in h and 'Your blood request is live' in h,'create request (id %s)'%rid)
# READ list + filter
c,h,*_=R('requests.php?group=O%2B&district=Bogura&status=Open')
check('Kamal' in h and 'Abdul Karim' in h and 'Ayesha' not in h,'list + filter by group/district')
c,h,*_=R('requests.php?q=TMSS&status=')
check('Kamal' in h and 'Abdul Karim' not in h,'search by hospital text')
# UPDATE by owner
c,h,*_=A('request_form.php?id='+rid)
c,h,*_=A('request_form.php?id='+rid,{'csrf':tok(h),'id':rid,'patient_name':'Kamal Hossain','blood_group':'O+','bags':'3','hospital':'TMSS Medical College','district':'Bogura','needed_date':'2027-02-01','contact_phone':'01799999999','note':'','status':'Open'})
check('Kamal Hossain' in h and 'Request updated' in h,'owner updates request')
# UPDATE by other user blocked
c,h,*_=R('request_form.php?id='+rid)
check('only edit your own' in h,'other user cannot open edit form')
c,h,*_=R('actions/request_delete.php',{'csrf':tok(h),'id':rid})
check('only delete your own' in h,'other user cannot delete')
# respond
c,h,*_=R('request_view.php?id='+rid)
c,h,*_=R('actions/respond.php',{'csrf':tok(h),'request_id':rid,'action':'offer','message':'Coming at 9'})
check('Thank you!' in h and 'Coming at 9' in h,'donor offers to donate')
c,h,*_=R('actions/respond.php',{'csrf':tok(h),'request_id':rid,'action':'offer','message':'again'})
check('already offered' in h,'duplicate offer blocked')
c,h,*_=A('request_view.php?id='+rid)
check('01711000001' in h,'owner sees responder phone')
c,h,*_=R('request_view.php?id='+rid)
check('01711000001' not in h.split('Donors who responded')[1].split('</ul>')[0],'non-owner does not see responder phones')
c,h,*_=R('actions/respond.php',{'csrf':tok(h),'request_id':rid,'action':'withdraw'})
check('offer was withdrawn' in h,'donor withdraws offer')
# CSRF
c,h,*_=R('actions/request_delete.php',{'csrf':'bad','id':rid},follow=False)
check(c==419,'missing/invalid CSRF token rejected (419)')
# donors page phones hidden when logged out
G=client(); c,h,*_=G('donors.php?group=O%2B')
check('Log in to see' in h and 'Rahim Uddin' in h,'donor search works; phones hidden for guests')
c,h,*_=G('donors.php?group=O-&available=1')
check('Nusrat' in h,'availability filter')
c,h,*_=G('donors.php?district=Rajshahi&available=1')
check('Sajid' not in h,'recent donor hidden when only-available is ticked')
# profile update + password + delete
c,h,*_=A('profile.php')
c,h,*_=A('profile.php',{'csrf':tok(h),'action':'profile','name':'Test User Edited','phone':'01799999999','blood_group':'A+','district':'Dhaka','last_donation':'2026-12-01'})
check('Profile updated' in h and 'Test User Edited' in h,'profile update')
c,h,*_=A('profile.php',{'csrf':tok(h),'action':'password','current_password':'secret12','new_password':'newpass99'})
check('Password changed' in h,'password change')
# delete request by owner
c,h,*_=A('actions/request_delete.php',{'csrf':tok(h),'id':rid})
check('Request deleted' in h,'owner deletes request')
c,h,*_=A('request_view.php?id='+rid)
check('Request not found' in h,'deleted request gone')
c,h,*_=A('profile.php')
c,h,*_=A('profile.php',{'csrf':tok(h),'action':'delete','confirm_password':'newpass99'})
check('account and all your data were deleted' in h,'account delete')
c,h,*_=A('login.php'); c,h,*_=A('login.php',{'csrf':tok(h),'email':'test@pub.edu','password':'newpass99'})
check('Wrong email or password' in h,'deleted account cannot log in')
# logout
c,h,*_=R('dashboard.php'); c,h,*_=R('actions/logout.php',{'csrf':tok(h)})
check('logged out' in h,'logout')
c,h,loc=R('dashboard.php',follow=False)
check(c==302 and 'login.php' in (loc or ''),'dashboard requires login after logout')
# XSS escaping
c,h,*_=R('login.php'); c,h,*_=R('login.php',{'csrf':tok(h),'email':'karima@example.com','password':'password123'})
c,h,*_=R('request_form.php')
c,h,*_=R('request_form.php',{'csrf':tok(h),'patient_name':'<script>alert(1)</script>','blood_group':'A+','bags':'1','hospital':'Test Hospital','district':'Dhaka','needed_date':'2027-03-01','contact_phone':'01711000002','note':''})
check('<script>alert(1)</script>' not in h and '&lt;script&gt;' in h,'HTML is escaped (no XSS)')
print(f'\n{ok} passed, {bad} failed'); sys.exit(1 if bad else 0)
