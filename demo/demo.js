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
    <a href="#visits">My appointments</a></form>`;
  const form = content.querySelector('form');
  const defaults = existing || {owner:'Riya Singh',pet:'Oreo',date:day(1),plan};
  for (const key of ['owner','pet','date','plan','payment','notes']) {
    if (defaults[key]) form.elements[key].value = defaults[key];
  }
  form.onsubmit = event => {
    event.preventDefault();
    const values = Object.fromEntries(new FormData(form));
    if (!values.pet.trim() || !values.owner.trim()) return alert('Enter a name for both the owner and pet.');
    if (existing) Object.assign(existing,values);
    else visits.unshift({...values,id:Date.now(),staff:team[0],rating:0});
    save();
    location.hash = 'visits';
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
  const items = visits.filter(v=>view!=='staff'||v.staff===team[0]);
  const summary = document.createElement('p');
  summary.textContent = (view==='staff'?team[0]+' · ':'') + items.length + ' visits';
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
      list(view);
    });
    if (view==='visits') {
      const rating = document.createElement('select');
      rating.setAttribute('aria-label','Rate staff for '+visit.pet);
      rating.add(new Option('Rate staff','0'));
      for (let n=1;n<=5;n++) rating.add(new Option(n+' / 5',String(n)));
      rating.value = String(visit.rating);
      rating.onchange = ()=>{visit.rating=Number(rating.value);save();list(view)};
      card.append(rating);
    }
    content.append(card);
  }
  content.insertAdjacentHTML('beforeend','<a href="#book-standard" class="btn">Book a visit</a>');
  button(content,'Reset demo',()=>{visits=sample();save();list(view)});
}
function render() {
  const route = location.hash.slice(1);
  const [action,key] = route.split('-');
  const existing = visits.find(v=>String(v.id)===key);
  if (Object.hasOwn(views,route)) list(route);
  else if (action==='book' && Object.hasOwn(plans,key)) book(key);
  else if (action==='edit' && existing) book(existing.plan,existing);
  else {dialog.close();return}
  if (!dialog.open) dialog.showModal();
  dialog.scrollTop = 0;
}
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
