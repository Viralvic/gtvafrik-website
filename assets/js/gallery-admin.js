(function($){
  'use strict';
  var grid=$('#gtv-gallery-items'),form=grid.closest('form'),dirty=false;
  function update(){grid.children().each(function(index){$(this).find('[data-field]').each(function(){this.name='items['+index+']['+this.dataset.field+']';});});$('#gtv-gallery-empty').toggle(!grid.children().length);}
  function changed(){dirty=true;update();$('#gtv-gallery-status').text(grid.children().length+' images. Save gallery to publish your changes.');}
  grid.sortable({items:'.gtv-gallery-card',handle:'.gtv-gallery-preview',update:changed});
  grid.on('input','input',changed);
  grid.on('click','[data-remove]',function(){ $(this).closest('.gtv-gallery-card').remove();changed();});
  grid.on('click','[data-move]',function(){var card=$(this).closest('.gtv-gallery-card'),earlier=Number(this.dataset.move)<0,other=earlier?card.prev():card.next();if(other.length){if(earlier)card.insertBefore(other);else card.insertAfter(other);changed();this.focus();}});
  $('#gtv-gallery-add').on('click',function(){var picker=wp.media({title:'Add gallery images',library:{type:'image'},button:{text:'Add to gallery'},multiple:true});picker.on('select',function(){picker.state().get('selection').each(function(model){var image=model.toJSON();if(grid.find('input[data-field="id"]').filter(function(){return Number(this.value)===image.id;}).length)return;var card=$('<article class="gtv-gallery-card"><div class="gtv-gallery-preview"></div><input type="hidden" data-field="id"><label>Caption<input type="text" maxlength="180" data-field="caption" placeholder="Describe this moment"></label><label>Image description (alt text)<input type="text" maxlength="250" data-field="alt" placeholder="Describe the image for accessibility"></label><div class="gtv-gallery-card__actions"><button type="button" class="button" data-move="-1" aria-label="Move image earlier">↑</button><button type="button" class="button" data-move="1" aria-label="Move image later">↓</button><button type="button" class="button" data-remove>Remove from gallery</button></div></article>');$('<img>').attr({src:image.sizes&&image.sizes.medium?image.sizes.medium.url:image.url,alt:''}).appendTo(card.find('.gtv-gallery-preview'));card.find('[data-field="id"]').val(image.id);card.find('[data-field="caption"]').val($('<div>').html(image.caption||'').text());card.find('[data-field="alt"]').val(image.alt||'');grid.append(card);});changed();});picker.open();});
  form.on('submit',function(){dirty=false;update();});
  window.addEventListener('beforeunload',function(e){if(dirty){e.preventDefault();e.returnValue='';}});
  update();
})(jQuery);
