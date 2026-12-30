{
 // WhatsApp number for every WhatsApp button (Andaman office).
 const WHATSAPP='919474280777';
 const $=id=>document.getElementById(id);
 const wa=text=>`https://wa.me/${WHATSAPP}?text=${encodeURIComponent(text)}`;
 document.querySelectorAll('[data-wa]').forEach(a=>a.href=wa('Hi, I want to know about your services.'));

 // Many computers have no email app set up, so open Gmail there. Phones keep the normal email link.
 if(matchMedia('(hover:hover) and (pointer:fine)').matches)document.querySelectorAll('a[href^="mailto:"]').forEach(a=>{
  a.href='https://mail.google.com/mail/?view=cm&fs=1&to='+a.href.slice(7)+'&su='+encodeURIComponent('Enquiry from the website');
  a.target='_blank';a.rel='noopener';
 });

 // People who switch off animations see a still picture of the ship.
 if(matchMedia('(prefers-reduced-motion:reduce)').matches){$('ship').autoplay=false;$('ship').pause()}

 const setMenu=open=>{$('nav').classList.toggle('open',open);$('menu').setAttribute('aria-expanded',open)};
 $('menu').addEventListener('click',()=>setMenu(!$('nav').classList.contains('open')));
 $('nav').addEventListener('click',()=>setMenu(false));
 document.addEventListener('keydown',e=>{if(e.key==='Escape')setMenu(false)});

 document.querySelectorAll('[data-s]').forEach(a=>a.addEventListener('click',()=>{$('service').value=a.dataset.s}));

 const mobile=()=>$('phone').value.replace(/\D/g,'').replace(/^(?:91|0)(?=\d{10}$)/,'');
 const rules={
  name:()=>$('name').value.trim().length<2?'Enter your name.':'',
  phone:()=>/^[6-9]\d{9}$/.test(mobile())?'':'Enter a 10-digit mobile number.',
  email:()=>$('email').value.trim()&&!/^\S+@\S+\.\S+$/.test($('email').value.trim())?'Check the email address.':'',
  message:()=>$('message').value.trim()?'':'Enter your message.'
 };
 const check=id=>{const m=rules[id]();$('e-'+id).textContent=m;$(id).setAttribute('aria-invalid',!!m);return !m};
 for(const id in rules)$(id).addEventListener('input',()=>{if($('e-'+id).textContent)check(id)});

 $('form').addEventListener('submit',e=>{
  e.preventDefault();
  const bad=Object.keys(rules).filter(id=>!check(id));
  if(bad.length){$(bad[0]).focus();return}
  const lines=['Hi Sun Cargo,','Name: '+$('name').value.trim(),'Mobile: '+mobile()];
  if($('email').value.trim())lines.push('Email: '+$('email').value.trim());
  lines.push('Service: '+$('service').value,'Message: '+$('message').value.trim());
  $('sendwa').href=wa(lines.join('\n'));
  $('form').hidden=true;$('done').hidden=false;$('done').focus();
 });
 $('again').addEventListener('click',()=>{$('form').reset();$('done').hidden=true;$('form').hidden=false;$('name').focus()});
}
