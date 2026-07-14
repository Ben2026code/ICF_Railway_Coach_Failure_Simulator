

// SEARCH COACH FUNCTION

function searchCoach(){

    let input =
    document.getElementById("search")
    .value
    .toLowerCase();


    let table =
    document.querySelector("table");


    let rows =
    table.getElementsByTagName("tr");


    for(let i=1;i<rows.length;i++){

        let coach =
        rows[i]
        .getElementsByTagName("td")[1];


        if(coach){

            let text =
            coach.textContent
            .toLowerCase();


            if(text.includes(input)){

                rows[i].style.display="";

            }

            else{

                rows[i].style.display="none";

            }

        }

    }

}





// DELETE CONFIRMATION

function deleteCoach(id){

    let confirmDelete =
    confirm(
    "⚠️ Are you sure you want to remove this coach?"
    );


    if(confirmDelete){

        window.location=
        "delete.php?id="+id;

    }

}





// HEALTH STATUS ANIMATION

document.addEventListener(
"DOMContentLoaded",
function(){


let bars =
document.querySelectorAll(".health span");


bars.forEach(
function(bar){


let value =
bar.style.width;


bar.style.width="0%";


setTimeout(()=>{


bar.style.transition=
"1.5s ease";


bar.style.width=value;


},300);



});


});





// AUTO REFRESH STATUS

function refreshCoachStatus(){

    console.log(
    "AI Coach Monitoring Active..."
    );


}


setInterval(
refreshCoachStatus,
10000
);





// AI ALERT POPUP

function aiAlert(message){


alert(
"🤖 AI Maintenance Alert\n\n"+
message
);


}