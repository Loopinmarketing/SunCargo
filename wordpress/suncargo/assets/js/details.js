// "Choose picture" button on the Contact details screen.
jQuery(function($){
 $('[data-sc-pick]').on('click',function(){
  const field=$('#'+$(this).data('sc-pick'));
  const frame=wp.media({title:'Choose picture',multiple:false,library:{type:'image'}});
  frame.on('select',()=>field.val(frame.state().get('selection').first().toJSON().url));
  frame.open();
 });
});
