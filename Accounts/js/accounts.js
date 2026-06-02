var frm=document.querySelector('#form');
function skill(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          var response=this.response;
          console.log(response)
          if(response==="Skill title can't be empty"){
            document.getElementById("title").style.border="1.3px solid red";
          }else if(response==="About skill can't be empty"){
            document.getElementById("about").style.border="1.3px solid red";
          }else{
            window.location.reload();
          }
        }
    }
xml.open("POST","add_skill.php",true)
var form= new FormData(frm);
xml.send(form);
}
function add_skill(){
  document.getElementById("skill").style.display="block";
}
function skill_delete(id){
  var xml=new XMLHttpRequest();
  xml.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        window.location.reload();
      }
  }
xml.open("POST","delete_skill.php",true)
xml.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
xml.send("id="+id);
}
function add_job(){
  document.getElementById("job").style.display="block";
}
function job(){
  var xml=new XMLHttpRequest();
  xml.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        var response=this.response;
        if(response==="Needed job can't be empty"){
          document.getElementById("title").style.border="1.3px solid red";
        }else if(response==="About job can't be empty"){
          document.getElementById("about").style.border="1.3px solid red";
        }else{
          window.location.reload();
        }
      }
  }
xml.open("POST","add_job.php",true)
var form= new FormData(frm);
xml.send(form);
}
function job_delete(id){
  var xml=new XMLHttpRequest();
  xml.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        window.location.reload();
      }
  }
xml.open("POST","delete_job.php",true)
xml.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
xml.send("id="+id);
}
function add_cert(){
  document.getElementById("cert").style.display="block";
}
function upload(){
  var img=document.getElementById("img");
  img.onchange=()=>{
    document.getElementById("image").style.border="none";
    if(img.value!=""){
      var xml=new XMLHttpRequest();
      xml.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
            var response=this.response;
            console.log(response);
            document.getElementById("image").src="../../Uploaded_img/"+response;
          }
      }
  xml.open("POST","upload.php",true)
  var form= new FormData(frm);
  xml.send(form);
    }
  }
}
function certificate(){
  var xml=new XMLHttpRequest();
  xml.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        var response=this.response;
        console.log(response)
        if(response==="Certificate title can't be empty"){
          document.getElementById("name").style.border="1.3px solid red";
        }else if(response==="You must upload a certificate"){
          document.getElementById("image").style.border="1.3px solid red";
        }else{
          window.location.reload();
        }
      }
  }
xml.open("POST","add_cert.php",true)
var form= new FormData(frm);
xml.send(form);
}
function cert_delete(id){
  var xml=new XMLHttpRequest();
  xml.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
            window.location.href="../worker?information=certificates";
      }
  }
xml.open("POST","delete_cert.php",true)
xml.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
xml.send("id="+id);
}