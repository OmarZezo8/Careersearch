var workplace=document.getElementById("workplace");
workplace.onchange=()=>{
  var xml=new XMLHttpRequest();
  xml.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var response=this.response;
      if(response=="No descriptions found"){
        document.getElementById('contents').innerHTML=response;
      }else{
        document.getElementById('contents').innerHTML=response;
      }
    }
  }
  xml.open("POST","../workplace_country.php",true)
  var form= new FormData(frm);
  xml.send(form);
}

function workplace_reset(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        var response=this.response;
        if(response=="No descriptions found"){
          document.getElementById('contents').innerHTML=response;
        }else{
          document.getElementById('contents').innerHTML=response;
        }
      }
    }
    xml.open("POST","../workplace_reset.php",true)
    xml.send();
  }