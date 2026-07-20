document.getElementById("appointmentForm").addEventListener("submit", function(e){

    let name=document.getElementById("client_name").value.trim();

    let phone=document.getElementById("phone").value.trim();

    let engine=document.getElementById("engine_no").value.trim();

    let license=document.getElementById("license_no").value.trim();

    let date=document.getElementById("appointment_date").value;

    let mechanic=document.getElementById("mechanic").value;

    if(name.length<3){

        alert("Name must contain at least 3 letters.");

        e.preventDefault();

        return;

    }

    let phonePattern=/^[0-9]{11}$/;

    if(!phonePattern.test(phone)){

        alert("Phone must contain exactly 11 digits.");

        e.preventDefault();

        return;

    }

    let enginePattern=/^[0-9]+$/;

    if(!enginePattern.test(engine)){

        alert("Engine number must contain only digits.");

        e.preventDefault();

        return;

    }

    if(license==""){

        alert("License number cannot be empty.");

        e.preventDefault();

        return;

    }

    let today=new Date();

    let selected=new Date(date);

    today.setHours(0,0,0,0);

    if(selected<today){

        alert("Appointment date cannot be in the past.");

        e.preventDefault();

        return;

    }

    if(mechanic==""){

        alert("Please select a mechanic.");

        e.preventDefault();

        return;

    }

});