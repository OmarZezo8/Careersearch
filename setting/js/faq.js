var btn=document.getElementsByClassName("sec");
for (i = 0; i < btn.length; i++){
    btn[i].addEventListener("click",function(){
        this.classList.toggle("active");
    })
}
