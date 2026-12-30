// Shows the Sun Cargo blocks in the editor. Their text comes from Sun Cargo > Contact details.
(function(wp,data){
 const el=wp.element.createElement,{useBlockProps,InspectorControls}=wp.blockEditor;
 data.blocks.forEach(({name,title})=>wp.blocks.registerBlockType(name,{
  apiVersion:3,title,category:'theme',icon:'location',supports:{html:false},
  edit:()=>el('div',useBlockProps(),
   el(InspectorControls,null,el(wp.components.PanelBody,{title:'Where to edit this'},
    el('p',null,'Phone numbers, addresses, email and WhatsApp are edited on one screen.'),
    el(wp.components.ExternalLink,{href:data.details},'Open Contact details'))),
   el(wp.components.Disabled,null,el(wp.serverSideRender,{block:name}))),
  save:()=>null
 }));
})(window.wp,window.suncargoBlocks);
