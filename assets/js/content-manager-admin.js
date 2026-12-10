(function($){
  'use strict';
  $(document).on('click','[data-gtv-media-select]',function(event){
    event.preventDefault();
    var button=$(this),field=button.closest('.gtv-content-image'),frame=wp.media({
      title:'Choose an image',
      library:{type:button.data('media-type')||'image'},
      button:{text:'Use this image'},
      multiple:false
    });
    frame.on('select',function(){
      var attachment=frame.state().get('selection').first().toJSON();
      field.find('[data-gtv-media-id]').val(attachment.id);
      field.find('[data-gtv-media-preview]').html($('<img>').attr({src:attachment.sizes&&attachment.sizes.medium?attachment.sizes.medium.url:attachment.url,alt:''}));
    });
    frame.open();
  });
  $(document).on('click','[data-gtv-media-remove]',function(event){
    event.preventDefault();
    var field=$(this).closest('.gtv-content-image');
    field.find('[data-gtv-media-id]').val('0');
    field.find('[data-gtv-media-preview]').html('<span>No image selected</span>');
  });
})(jQuery);
