const dialog = document.querySelector('dialog');
const content = document.querySelector('#content');
const heading = document.querySelector('#title');
const plans = { basic:1000, standard:2000, premium:3500 };
const views = {visits:'My appointments', staff:'Staff view', admin:'Admin dashboard'};
const team = ['Anika Rao', 'Kabir Shah'];
function day(offset) {
  const d = new Date();
  d.setDate(d.getDate()+offset);
  return [d.getFullYear(), String(d.getMonth()+1).padStart(2,'0'), String(d.getDate()).padStart(2,'0')].join('-');
}
const sample = () => ['Milo','Luna'].map((pet,i)=>({
  id:i+1, pet, owner:'Riya Singh', date:day(i+3), plan:i?'basic':'premium',
  staff:team[i], payment:'Cash', notes:'', rating:0
}));
let visits = JSON.parse(sessionStorage.getItem('visits') || 'null') || sample();
function save() {
  sessionStorage.setItem('visits',JSON.stringify(visits));
}
function button(parent,label,action) {
  const b = document.createElement('button');
  b.textContent = label;
  b.onclick = action;
  parent.append(b);
}
function book(plan,existing) {
  heading.textContent = existing ? 'Edit appointment' : 'Book pet care';
  content.innerHTML = `<form method="dialog">
    <label>Full name<input name="owner" required maxlength="55"></label>
    <label>Pet name<input name="pet" required maxlength="45"></label>
    <label>Date<input name="date" type="date" min="${day(0)}" required></label>
    <label>Plan<select name="plan">${Object.entries(plans).map(([tier,price])=>
      `<option value="${tier}">${tier.toUpperCase()} · ₹${price}</option>`).join('')}</select></label>
    <label>Payment method<select name="payment"><option>Cash</option><option>UPI</option><option>Credit Card/Debit Card</option><option>Other</option></select></label>
    <label>Special instructions<textarea name="notes" maxlength="240"></textarea></label>
    <button class="btn">${existing?'Save changes':'Book demo visit'}</button>
    <a href="#${session.role}">Back to appointments</a></form>`;
  const form = content.querySelector('form');
  const defaults = existing || {owner:session.name,pet:'Oreo',date:day(1),plan};
  for (const key of ['owner','pet','date','plan','payment','notes']) {
    if (defaults[key]) form.elements[key].value = defaults[key];
  }
  form.onsubmit = event => {
    event.preventDefault();
    const values = Object.fromEntries(new FormData(form));
    if (!values.pet.trim() || !values.owner.trim()) return alert('Enter a name for both the owner and pet.');
    if (existing) Object.assign(existing,values);
    else visits.unshift({...values,customer:session.id,id:Date.now(),staff:team[0],rating:0});
    save();
    location.hash = session.role;
  };
}
function list(view) {
  heading.textContent = views[view];
  content.innerHTML = '<nav></nav>';
  for (const [route,label] of Object.entries(views)) {
    const a = document.createElement('a');
    a.href = '#'+route;
    a.textContent = label;
    if (route===view) a.setAttribute('aria-current','page');
    content.querySelector('nav').append(a);
  }
  const items = visits.filter(v=>visibleVisit(v));
  const summary = document.createElement('p');
  summary.textContent = (view==='staff'?team[0]+' · ':'') + items.length + (items.length === 1 ? ' visit' : ' visits');
  if (view==='admin') summary.textContent += ' · '+team.length+' staff · ₹'+items.reduce((n,v)=>n+plans[v.plan],0)+' booked';
  content.append(summary);
  for (const visit of items) {
    const card = document.createElement('article');
    const title = document.createElement('h3');
    title.textContent = visit.pet+' · '+visit.date;
    const info = document.createElement('p');
    info.textContent = [visit.owner,visit.plan,'₹'+plans[visit.plan],visit.payment,visit.staff,visit.notes,
      visit.rating ? visit.rating+'/5 stars':''].filter(Boolean).join(' · ');
    card.append(title,info);
    button(card,'Edit',()=>location.hash='edit-'+visit.id);
    button(card,'Cancel visit',()=>{
      if (!confirm('Remove this demo appointment?')) return;
      visits = visits.filter(v=>v!==visit);
      save();
      render();
    });
    if (view==='visits') {
      const rating = document.createElement('select');
      rating.setAttribute('aria-label','Rate staff for '+visit.pet);
      rating.add(new Option('Rate staff','0'));
      for (let n=1;n<=5;n++) rating.add(new Option(n+' / 5',String(n)));
      rating.value = String(visit.rating);
      rating.onchange = ()=>{visit.rating=Number(rating.value);save();render()};
      card.append(rating);
    }
    content.append(card);
  }
  if (view==='visits') content.insertAdjacentHTML('beforeend','<a href="#book-standard" class="btn">Book a visit</a>');
  button(content,'Reset demo',()=>{visits=sample();save();render()});
}
const roles = {visits:'Customer', staff:'Staff', admin:'Admin'};
const accountLink = document.querySelector('#account');
let session = JSON.parse(sessionStorage.getItem('demoAccount') || 'null');
const profiles = JSON.parse(sessionStorage.getItem('demoProfiles') || '[]');

function setAccount(next) {
  session = next;
  sessionStorage.setItem('demoAccount',JSON.stringify(next));
  updateMenu();
  render();
}

function updateMenu() {
  accountLink.textContent = session ? 'Log out Â· '+session.name : 'Log in / Sign up';
  accountLink.href = session ? '#logout' : '#visits';
}

function login(role,signup=false) {
  heading.textContent = signup ? 'Create a demo profile' : roles[role]+' login';
  content.innerHTML = '<nav></nav>';
  for (const [key,label] of Object.entries(roles)) {
    const a = document.createElement('a');
    a.href = '#'+key;
    a.textContent = label;
    if (key===role) a.setAttribute('aria-current','page');
    content.querySelector('nav').append(a);
  }
  const name = {visits:'Riya Singh',staff:team[0],admin:'Demo admin'}[role];
  const text = document.createElement('p');
  text.textContent = signup ? 'Choose a fictional name. Your profile lasts only in this tab.' :
    'Simulated login as '+name+'. No password needed.';
  content.append(text);
  if (!signup) {
    button(content,'Try demo account',()=>setAccount({role,name,id:role}));
    content.lastChild.className='btn';
  }
  if (role!=='visits') return;
  if (!signup) {
    for (const profile of profiles) button(content,'Continue as '+profile.name,()=>setAccount(profile));
    button(content,'Sign up',()=>login(role,true));
    return;
  }
  content.insertAdjacentHTML('beforeend','<form method="dialog"><label>Demo name<input required maxlength="30" autocomplete="off"></label><button class="btn">Create profile</button></form>');
  const form = content.querySelector('form');
  form.onsubmit = event=>{
    event.preventDefault();
    const name = form.querySelector('input').value.trim();
    if (!name || [team[0],'Demo admin','Riya Singh',...profiles.map(p=>p.name)].some(n=>n.toLowerCase()===name.toLowerCase()))
      return alert('Choose a different demo name.');
    const profile = {role,name,id:crypto.randomUUID()};
    profiles.push(profile);
    sessionStorage.setItem('demoProfiles',JSON.stringify(profiles));
    setAccount(profile);
  };
  button(content,'Back to login',()=>login(role));
}

function visibleVisit(visit) {
  if (session.role==='admin') return true;
  if (session.role==='staff') return visit.staff===team[0];
  return (visit.customer || 'visits')===session.id;
}

function render() {
  const route = location.hash.slice(1);
  const [action,key] = route.split('-');
  if (route==='logout') {
    dismiss();
    content.replaceChildren();
    setAccount(null);
    return;
  }
  const booking = action==='book' && Object.hasOwn(plans,key);
  const editing = action==='edit' && /^\d+$/.test(key);
  if (!booking && !editing && !Object.hasOwn(views,route)) {
    dialog.close();
    return;
  }
  const role = booking ? 'visits' : editing ? session?.role || 'visits' : route;
  if (session?.role!==role) login(role);
  else if (booking) book(key);
  else if (editing) {
    const visit = visits.find(v=>String(v.id)===key && visibleVisit(v));
    if (visit) book(visit.plan,visit);
    else location.replace('#'+role);
  } else list(role);
  if (session) button(content,'Log out',()=>location.hash='logout');
  if (!dialog.open) dialog.showModal();
  dialog.scrollTop = 0;
}
updateMenu();
function dismiss() {
  dialog.close();
  history.replaceState(null,'',location.pathname);
}
document.querySelector('#close').onclick = dismiss;
dialog.oncancel = dismiss;
window.addEventListener('hashchange',render);
document.querySelector('#myform').onsubmit = event=>{
  event.preventDefault();
  event.target.querySelector('[role=status]').textContent='Demo complete. Nothing was sent or stored.';
  event.target.reset();
};
render();
