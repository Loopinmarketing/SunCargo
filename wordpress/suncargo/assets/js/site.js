(()=>{
 const $=id=>document.getElementById(id);
 const number=suncargo.whatsapp.replace(/\D/g,'').replace(/^0+/,'').replace(/^(?=\d{10}$)/,'91');
 const wa=text=>`https://wa.me/${number}?text=${encodeURIComponent(text)}`;
 const opened=Date.now();

 // Many computers have no email app set up, so open Gmail there. Phones keep the normal email link.
 if(matchMedia('(hover:hover) and (pointer:fine)').matches)document.querySelectorAll('a[href^="mailto:"]').forEach(a=>{
  a.href='https://mail.google.com/mail/?view=cm&fs=1&to='+a.href.slice(7)+'&su='+encodeURIComponent('Enquiry from the website');
  a.target='_blank';a.rel='noopener';
 });

 const nav=document.querySelector('.top nav');
 const setMenu=open=>{nav.classList.toggle('open',open);$('menu').setAttribute('aria-expanded',open)};
 $('menu').addEventListener('click',()=>setMenu(!nav.classList.contains('open')));
 nav.addEventListener('click',e=>{if(e.target.closest('a'))setMenu(false)});
 document.addEventListener('keydown',e=>{if(e.key==='Escape')setMenu(false)});

 // Phones show the comparison table as boxes, so each box needs its column name.
 document.querySelectorAll('.vs').forEach(t=>{
  const names=[...t.querySelectorAll('thead th')].map(x=>x.textContent);
  t.querySelectorAll('tbody tr').forEach(r=>[...r.cells].forEach((c,i)=>{if(i&&names[i])c.dataset.l=names[i]}));
 });

 if(!$('form'))return;

 // "Enquire" on a service card picks that service in the form.
 document.querySelectorAll('.serv article').forEach(card=>card.addEventListener('click',e=>{
  if(!e.target.closest('a[href="#contact"]'))return;
  const name=card.querySelector('h3')?.textContent.trim();
  if([...$('service').options].some(o=>o.value===name))$('service').value=name;
 }));

 const mobile=()=>$('phone').value.replace(/\D/g,'').replace(/^(?:91|0)(?=\d{10}$)/,'');
 const rules={
  name:()=>$('name').value.trim().length<2?'Enter your name.':'',
  phone:()=>/^[6-9]\d{9}$/.test(mobile())?'':'Enter a 10-digit mobile number.',
  email:()=>$('email').value.trim()&&!/^\S+@\S+\.\S+$/.test($('email').value.trim())?'Check the email address.':'',
  message:()=>$('message').value.trim()?'':'Enter your message.'
 };
 const check=id=>{const m=rules[id]();$('e-'+id).textContent=m;$(id).setAttribute('aria-invalid',!!m);return !m};
 for(const id in rules)$(id).addEventListener('input',()=>{if($('e-'+id).textContent)check(id)});

 $('form').addEventListener('submit',async e=>{
  e.preventDefault();
  const bad=Object.keys(rules).filter(id=>!check(id));
  if(bad.length){$(bad[0]).focus();return}
  const lines=['Hi Sun Cargo,','Name: '+$('name').value.trim(),'Mobile: '+mobile()];
  if($('email').value.trim())lines.push('Email: '+$('email').value.trim());
  lines.push('Service: '+$('service').value,'Message: '+$('message').value.trim());
  const send=$('form').querySelector('button'),label=send.textContent;
  send.disabled=true;send.textContent='Sending...';$('e-form').textContent='';
  try{
   const answer=await fetch(suncargo.endpoint,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({
    name:$('name').value,phone:mobile(),email:$('email').value.trim(),service:$('service').value,message:$('message').value,
    website:$('website').value,seconds:Math.round((Date.now()-opened)/1000)})});
   if(!answer.ok)throw new Error((await answer.json().catch(()=>({}))).message||'');
   $('sendwa').href=wa(lines.join('\n'));
   $('form').hidden=true;$('done').hidden=false;$('done').focus();
  }catch(error){
   $('e-form').textContent=error.name==='Error'&&error.message||'Your message was not sent. Please check your internet, call us or use WhatsApp.';
  }
  send.disabled=false;send.textContent=label;
 });
 $('again').addEventListener('click',()=>{$('form').reset();$('done').hidden=true;$('form').hidden=false;$('name').focus()});
})();
