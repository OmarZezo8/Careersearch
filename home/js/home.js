var frm=document.querySelector(".country form");
var sel=document.querySelector("select");
var val=sel.options.item(0).text;
sel.addEventListener("click",function(){
  sel.remove(sel.options.namedItem("count").text);
})





