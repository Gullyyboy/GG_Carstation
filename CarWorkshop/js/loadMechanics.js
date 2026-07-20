document
.getElementById("appointment_date")
.addEventListener("change", loadMechanics);

function loadMechanics()
{

    let date=document.getElementById("appointment_date").value;

    if(date=="")
    {
        return;
    }

    let xhr=new XMLHttpRequest();

    xhr.open("GET","get_mechanics.php?date="+date,true);

    xhr.onload=function()
    {
        document.getElementById("mechanic").innerHTML=this.responseText;
    }

    xhr.send();

}