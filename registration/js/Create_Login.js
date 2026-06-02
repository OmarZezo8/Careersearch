function show(){
    var eye=document.querySelector(".eye");
    eye.classList.toggle("active");
    var pass=document.querySelector("#pass");
    if(pass.type=="password"){
        pass.type="text"
    }else{
        pass.type="password"
    }
}
var file=document.getElementById("file");
var btn=document.getElementById("btn");
btn.addEventListener("click",function(){
   file.click();
})
var sel=document.querySelector("select");
var val=sel.options.item(0).text;
sel.addEventListener("click",function(){
    sel.remove(sel.options.namedItem("count").text)
})
