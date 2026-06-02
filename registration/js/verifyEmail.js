var frm=document.querySelector('.verify form');
function worker_resend(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        var response=this.response;
        console.log(response);
    }
xml.open("POST","resend.php",true)
var form= new FormData(frm);
xml.send(form);
}
function workplace_resend(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        var response=this.response;
        console.log(response);
    }
xml.open("POST","resend.php",true)
var form= new FormData(frm);
xml.send(form);
}