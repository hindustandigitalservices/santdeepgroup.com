
(function(){
  'use strict';
  const API='submit-lead.php';
  const numbers=[
    {label:'Number 1',display:'+91 8605159082',digits:'918605159082'},
    {label:'Number 2',display:'+91 9175560169',digits:'919175560169'}
  ];
  const modal=document.getElementById('lead-capture-modal');
  if(!modal) return;
  const entry=document.getElementById('lead-entry-stage');
  const destination=document.getElementById('lead-destination-stage');
  const form=document.getElementById('floating-lead-form');
  const feedback=document.getElementById('floating-lead-feedback');
  const submit=document.getElementById('floating-lead-submit');
  const list=document.getElementById('lead-destination-list');
  let selectedAction='Call';
  let lastFocused=null;
  const close=()=>{modal.classList.remove('is-open');modal.setAttribute('aria-hidden','true');document.body.classList.remove('lead-modal-open');if(lastFocused)lastFocused.focus();};
  const open=(action,trigger)=>{selectedAction=action;lastFocused=trigger;entry.hidden=false;destination.hidden=true;form.reset();feedback.textContent='';feedback.className='lead-modal__feedback';submit.disabled=false;submit.textContent='Continue';modal.classList.add('is-open');modal.setAttribute('aria-hidden','false');document.body.classList.add('lead-modal-open');setTimeout(()=>document.getElementById('lead-full-name').focus(),30);};
  document.querySelectorAll('[data-lead-action]').forEach(btn=>btn.addEventListener('click',()=>open(btn.dataset.leadAction,btn)));
  modal.querySelectorAll('[data-lead-close]').forEach(el=>el.addEventListener('click',close));
  document.addEventListener('keydown',e=>{if(e.key==='Escape'&&modal.classList.contains('is-open'))close();});
  function showDestinations(){
    entry.hidden=true;destination.hidden=false;
    document.getElementById('lead-destination-title').textContent=selectedAction==='Call'?'Which number would you like to call?':'Which number would you like to WhatsApp?';
    list.innerHTML='';
    numbers.forEach((n)=>{
      const a=document.createElement('a');
      a.className='lead-destination-option';
      if(selectedAction==='Call'){
        a.href='tel:+'+n.digits;
        a.innerHTML='<span>'+n.label+'<small>'+n.display+'</small></span><i class="fas fa-phone-alt" aria-hidden="true"></i>';
      }else{
        const msg=encodeURIComponent('Hello, I visited your website and would like to know more about your services.');
        a.href='https://wa.me/'+n.digits+'?text='+msg;
        a.target='_blank';a.rel='noopener noreferrer';
        a.innerHTML='<span>'+n.label+'<small>'+n.display+'</small></span><i class="fab fa-whatsapp" aria-hidden="true"></i>';
      }
      a.addEventListener('click',()=>{setTimeout(close,150);});
      list.appendChild(a);
    });
  }
  form.addEventListener('submit',async e=>{
    e.preventDefault();
    const name=form.elements.name.value.trim();
    const phone=form.elements.phone.value.trim();
    if(!name){feedback.textContent='Please enter your full name.';form.elements.name.focus();return;}
    if(!/^[+]?[\d\s()-]{8,18}$/.test(phone)||phone.replace(/\D/g,'').length<10){feedback.textContent='Please enter a valid contact number.';form.elements.phone.focus();return;}
    submit.disabled=true;submit.textContent='Submitting...';feedback.textContent='';
    const payload=new FormData();payload.append('name',name);payload.append('phone',phone);payload.append('lead_type',selectedAction);payload.append('action',selectedAction);
    try{
      const response=await fetch(API,{method:'POST',body:payload,headers:{'Accept':'application/json'}});
      const result=await response.json();
      if(!response.ok||result.success!==true) throw new Error(result.message||'Submission failed. Please try again.');
      showDestinations();
    }catch(err){
      feedback.textContent=err.message||'Unable to submit your details. Please try again.';
      submit.disabled=false;submit.textContent='Retry';
    }
  });

  // Contact page enquiry form: preserve all existing fields and send once to the same server relay.
  const enquiry=document.getElementById('website-enquiry-form');
  if(enquiry){
    enquiry.addEventListener('submit',async e=>{
      e.preventDefault();
      const button=enquiry.querySelector('[type="submit"]');
      const status=enquiry.querySelector('.lead-form-feedback');
      if(button){button.disabled=true;button.dataset.originalText=button.textContent;button.textContent='Submitting...';}
      if(status){status.textContent='';status.className='lead-form-feedback';}
      try{
        const response=await fetch(enquiry.action,{method:'POST',body:new FormData(enquiry),headers:{'Accept':'application/json'}});
        const result=await response.json();
        if(!response.ok||result.success!==true) throw new Error(result.message||'Unable to submit your enquiry.');
        if(status){status.textContent='Thank you. Your enquiry has been submitted.';status.classList.add('is-success');}
        enquiry.reset();
      }catch(err){
        if(status){status.textContent=err.message||'Submission failed. Please try again.';status.classList.add('is-error');}
      }finally{
        if(button){button.disabled=false;button.textContent=button.dataset.originalText||'Send Message';}
      }
    });
  }
})();
