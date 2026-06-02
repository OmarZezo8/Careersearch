var header=document.querySelector("header");
var headerY=0;
window.addEventListener("scroll",()=>{
    var scrollY=window.pageYOffset;
    if(scrollY>headerY){
        header.style.top='-70px';
    }else{
        header.style.top='0px';
    }
    headerY=scrollY;
})