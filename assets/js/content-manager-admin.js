(function($){
  'use strict';
  $(document).on('click','[data-gtv-media-select]',function(event){
    event.preventDefault();
    var button=$(this),field=button.closest('.gtv-content-row');
    if(!field.length)field=button.closest('.gtv-content-image');
    var frame=wp.media({
      title:'Choose an image',
      library:{type:button.data('media-type')||'image'},
      button:{text:'Use this image'},
      multiple:false
    });
    frame.on('select',function(){
      var attachment=frame.state().get('selection').first().toJSON();
      field.find('[data-gtv-media-id]').val(attachment.id);
      field.find('[data-gtv-media-url]').val(attachment.url);
      field.find('[data-gtv-media-preview]').html($('<img>').attr({src:attachment.sizes&&attachment.sizes.medium?attachment.sizes.medium.url:attachment.url,alt:''}));
    });
    frame.open();
  });
  $(document).on('click','[data-gtv-media-remove]',function(event){
    event.preventDefault();
    var field=$(this).closest('.gtv-content-image');
    field.find('[data-gtv-media-id]').val('0');
    field.find('[data-gtv-media-url]').val('');
    field.find('[data-gtv-media-preview]').html('<span>No image selected</span>');
  });
  $(document).on('click','[data-add-row]',function(){
    var type=$(this).data('add-row'),list=$('[data-repeater="'+type+'"]').first(),template=$('#gtv-'+(type==='brands'?'brand':type==='programming'?'programming':'spotlight')+'-row-template');
    if(!list.length||!template.length)return;
    var max=-1,pattern=new RegExp('\\['+type+'\\]\\[(\\d+)\\]');
    list.find('[name]').each(function(){var match=this.name.match(pattern);if(match)max=Math.max(max,Number(match[1]));});
    var html=template.html().replaceAll('__INDEX__',String(max+1));list.append(html);
    list.children('.gtv-content-row').last().find('strong').first().text((type==='brands'?'Client logo ':'Carousel image ')+(list.children('.gtv-content-row').length));
  });
  $(document).on('click','[data-remove-row]',function(){var row=$(this).closest('.gtv-content-row'),list=row.parent();row.remove();list.children('.gtv-content-row').each(function(i){$(this).find('header strong').first().text((list.data('repeater')==='brands'?'Client logo ':'Carousel image ')+(i+1));});});
})(jQuery);
