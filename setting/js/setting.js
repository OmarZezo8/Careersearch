function appear(){
    document.getElementById('window').style.display="block";
}
function disappear(){
    document.getElementById('window').style.display="none";
}
function logOut(){
        var xml=new XMLHttpRequest();
        xml.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                window.location.reload();
            }
        }
    xml.open("GET","../log_out.php")
    xml.send();
}
function delete_worker(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            window.location.reload();
        }
    }
xml.open("GET","delete.php")
xml.send();
}
function delete_workplace(){
    var xml=new XMLHttpRequest();
    xml.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            window.location.reload();
        }
    }
xml.open("GET","delete.php")
xml.send();
}