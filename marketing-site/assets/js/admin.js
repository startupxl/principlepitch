(function(){
  'use strict';
  document.addEventListener('submit',function(e){var m=e.target.getAttribute('data-confirm');if(m&&!confirm(m))e.preventDefault()});
  function reindex(fs){
    var base=fs.dataset.name;
    fs.querySelectorAll('.rows > .rrow').forEach(function(r,i){
      r.querySelectorAll('[name]').forEach(function(el){el.name=el.name.replace(/^(.*?)\[(?:\d+|__i__)\]/,function(_,b){return b+'['+i+']'})});
    });
  }
  document.addEventListener('click',function(e){
    var t=e.target;
    var fs=t.closest('fieldset.rep');if(!fs)return;
    if(t.hasAttribute('data-add')){
      var tpl=fs.querySelector('template').innerHTML,d=document.createElement('div');d.innerHTML=tpl.trim();
      fs.querySelector('.rows').appendChild(d.firstChild);reindex(fs);return;
    }
    var act=t.getAttribute('data-act');if(!act)return;
    var row=t.closest('.rrow'),rows=row.parentNode;
    if(act==='del')row.remove();
    if(act==='up'&&row.previousElementSibling)rows.insertBefore(row,row.previousElementSibling);
    if(act==='down'&&row.nextElementSibling)rows.insertBefore(row.nextElementSibling,row);
    reindex(fs);
  });
})();
