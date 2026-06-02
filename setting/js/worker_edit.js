const nameForm=document.querySelector(".nameBox form");
nameForm.onsubmit=(e)=>{
    e.preventDefault();
}
function name_edit(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          var response=this.response;
          document.getElementById("name_worker_err").innerHTML=response;
          if(response==="Name can't be empty"){
        }else{
            window.location.reload();
        }
        }
    }
xml.open("POST","worker_edit/name.php",true)
var form= new FormData(nameForm);
xml.send(form);
}
const imgForm=document.querySelector(".imgBox form");
function img_edit(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          var response=this.response;
          document.getElementById("img_worker_err").innerHTML=response;
          if(response==="Image can't be empty"){
        }else{
            window.location.reload();
        }
        }
    }
xml.open("POST","worker_edit/img.php",true)
var form= new FormData(imgForm);
xml.send(form);
}
function dfault(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            window.location.reload();
        }
    }
xml.open("POST","worker_edit/default.php",true);
xml.send();
}

const emailForm=document.querySelector(".emailBox form");
emailForm.onsubmit=(e)=>{
    e.preventDefault();
}
function email_edit(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          var response=this.response;
          document.getElementById("email_worker_err").innerHTML=response;
          if(response==="Email can't be empty"||response==="Invalid Email format"||response==="Email is already used"){
        }else{
            window.location.href="verify_email_worker.php";
        }
        }
    }
xml.open("POST","worker_edit/email.php",true)
var form= new FormData(emailForm);
xml.send(form);
}
const typeForm=document.querySelector(".typeBox form");
typeForm.onsubmit=(e)=>{
    e.preventDefault();
}
function type_edit(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          var response=this.response;
          document.getElementById("type_worker_err").innerHTML=response;
          if(response==="Career can't be empty"){
        }else{
            window.location.reload();
        }
        }
    }
xml.open("POST","worker_edit/type.php",true)
var form= new FormData(typeForm);
xml.send(form);
}
const genderForm=document.querySelector(".genderBox form");
genderForm.onsubmit=(e)=>{
    e.preventDefault();
}
function gender_edit(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          var response=this.response;
          document.getElementById("gender_worker_err").innerHTML=response;
          if(response==="Please choose gender"){
        }else{
            window.location.reload();
        }
        }
    }
xml.open("POST","worker_edit/gender.php",true)
var form= new FormData(genderForm);
xml.send(form);
}
const descriptionForm=document.querySelector(".descriptionBox form");
descriptionForm.onsubmit=(e)=>{
    e.preventDefault();
}
function description_edit(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          var response=this.response;
          document.getElementById("description_worker_err").innerHTML=response;
          if(response==="Description can't be empty"||response==="Description can't be lessthan 50 characters"||response==="Description can't be morethan 6500 characters"){
          }else{
            window.location.reload();
          }
        }
    }
xml.open("POST","worker_edit/description.php",true)
var form= new FormData(descriptionForm);
xml.send(form);
}
var sel=document.querySelector("select");
var val=sel.options.item(0).text;
sel.addEventListener("click",function(){
    sel.remove(sel.options.namedItem("count").text)
})
const countryForm=document.querySelector(".countryBox form");
countryForm.onsubmit=(e)=>{
    e.preventDefault();
}
function country_edit(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          var response=this.response;
          document.getElementById("country_worker_err").innerHTML=response;
          if(response==="Please choose a country"){
          }else{
            window.location.reload();
          }
        }
    }
xml.open("POST","worker_edit/country.php",true)
var form= new FormData(countryForm);
xml.send(form);
}
