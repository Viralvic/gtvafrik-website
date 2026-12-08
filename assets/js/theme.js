(function(){
  'use strict';
  document.querySelectorAll('.site-header--homepage .menu-toggle').forEach(function(toggle){var menu=toggle.closest('.site-header').querySelector('.mobile-menu');if(menu){toggle.addEventListener('click',function(){var open=toggle.getAttribute('aria-expanded')==='true';toggle.setAttribute('aria-expanded',String(!open));menu.hidden=open;});menu.querySelectorAll('a').forEach(function(link){link.addEventListener('click',function(){toggle.setAttribute('aria-expanded','false');menu.hidden=true;});});}});
  document.querySelectorAll('[data-carousel]').forEach(function(carousel){
    var track=carousel.querySelector('.carousel__track'),prev=carousel.querySelector('[data-prev]'),next=carousel.querySelector('[data-next]');
    function move(dir){track.scrollBy({left:dir*track.clientWidth*.82,behavior:'smooth'});}
    if(prev)prev.addEventListener('click',function(){move(-1);});
    if(next)next.addEventListener('click',function(){move(1);});
  });
  function closeModal(modal){modal.close();modal.querySelectorAll('video').forEach(function(v){v.pause();});var stage=modal.querySelector('.media-modal__stage');if(modal.id==='proof-modal')stage.innerHTML='';}
  document.querySelectorAll('.media-modal').forEach(function(modal){modal.querySelector('.media-modal__close').addEventListener('click',function(){closeModal(modal);});modal.addEventListener('click',function(e){if(e.target===modal)closeModal(modal);});});
  document.querySelectorAll('[data-modal]').forEach(function(button){button.addEventListener('click',function(){var modal=document.getElementById(button.dataset.modal),video=modal.querySelector('video');modal.showModal();if(video){video.muted=false;video.currentTime=0;video.load();var start=function(){video.play().catch(function(){});};if(video.readyState>=2){start();}else{video.addEventListener('canplay',start,{once:true});}}});});
  var proofModal=document.getElementById('proof-modal');
  document.querySelectorAll('.proof-card').forEach(function(card){var trigger=card.matches('button')?card:card.querySelector('.proof-card__watch');if(!trigger)return;trigger.addEventListener('click',function(){var stage=proofModal.querySelector('.media-modal__stage');proofModal.querySelector('h2').textContent=card.dataset.proofTitle;if(card.dataset.proofType==='youtube'){stage.innerHTML='<iframe title="'+card.dataset.proofTitle+'" src="'+card.dataset.proofSrc+'" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';}else{stage.innerHTML='<video controls autoplay playsinline><source src="'+card.dataset.proofSrc+'"></video>';}proofModal.showModal();});});
  document.querySelectorAll('.proof-card').forEach(function(card){var preview=card.querySelector('.proof-card__preview video');if(!preview)return;var play=function(){preview.play().catch(function(){});};var pause=function(){preview.pause();};card.addEventListener('mouseenter',play);card.addEventListener('mouseleave',pause);card.addEventListener('focus',play);card.addEventListener('blur',pause);});

  document.querySelectorAll('footer *').forEach(function(el){if(el.childNodes.length===1&&el.firstChild.nodeType===3&&el.textContent.indexOf('Copyright © 2025')!==-1)el.textContent=el.textContent.replace('Copyright © 2025','Copyright © 2026');});
}());


(function(){
  'use strict';
  document.querySelectorAll('textarea[data-word-limit]').forEach(function(field){
    var form=field.closest('form'), counter=field.parentElement.querySelector('[data-word-count]'), limit=Number(field.dataset.wordLimit);
    function update(){
      var value=field.value.trim(), count=value?value.split(/\s+/u).length:0;
      field.setCustomValidity(count>limit?'Please keep your brief to '+limit+' words or fewer.':'');
      if(counter)counter.textContent=count+' / '+limit+' words';
    }
    field.addEventListener('input',update);
    form.addEventListener('submit',function(event){update();if(!field.checkValidity()){event.preventDefault();field.reportValidity();}});
    update();
  });
})();
(function(){
  'use strict';
  var dialog=document.querySelector('.gallery-lightbox'),links=Array.from(document.querySelectorAll('[data-gallery-image]'));
  if(!dialog||!links.length||!dialog.showModal)return;
  var active=0,opener=null,previousOverflow='';
  function show(index){active=(index+links.length)%links.length;var link=links[active];dialog.querySelector('img').src=link.dataset.galleryImage;dialog.querySelector('img').alt=link.dataset.alt||'';dialog.querySelector('figcaption').textContent=(link.dataset.caption?link.dataset.caption+' · ':'')+(active+1)+' / '+links.length;}
  links.forEach(function(link,index){link.addEventListener('click',function(e){e.preventDefault();opener=link;show(index);previousOverflow=document.body.style.overflow;document.body.style.overflow='hidden';dialog.showModal();});});
  dialog.querySelector('.gallery-lightbox__close').addEventListener('click',function(){dialog.close();});
  dialog.querySelector('[data-gallery-prev]').addEventListener('click',function(){show(active-1);});
  dialog.querySelector('[data-gallery-next]').addEventListener('click',function(){show(active+1);});
  dialog.addEventListener('keydown',function(e){if(e.key==='ArrowLeft'){e.preventDefault();show(active-1);}if(e.key==='ArrowRight'){e.preventDefault();show(active+1);}});
  dialog.addEventListener('click',function(e){if(e.target===dialog)dialog.close();});
  dialog.addEventListener('close',function(){document.body.style.overflow=previousOverflow;if(opener)opener.focus();});
})();
