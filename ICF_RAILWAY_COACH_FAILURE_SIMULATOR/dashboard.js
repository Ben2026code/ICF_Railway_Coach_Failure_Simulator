/*=========================================================
    AI Railway Coach Failure Simulator v3.0
    Dashboard JavaScript - Part 1A
=========================================================*/


// ================= LIVE CLOCK ================= //

function updateClock(){

    const clock = document.getElementById("clock");

    if(clock){

        let now = new Date();

        let hours = now.getHours()
        .toString()
        .padStart(2,'0');

        let minutes = now.getMinutes()
        .toString()
        .padStart(2,'0');

        let seconds = now.getSeconds()
        .toString()
        .padStart(2,'0');


        clock.innerHTML = 
        `${hours}:${minutes}:${seconds}`;

    }

}


setInterval(updateClock,1000);

updateClock();



// ================= COUNTER ANIMATION ================= //

const counters = document.querySelectorAll(".counter");


counters.forEach(counter=>{


    counter.innerText="0";


    const updateCounter = ()=>{


        const target = +counter.dataset.target;


        const current = +counter.innerText;


        const increment = target / 80;


        if(current < target){

            counter.innerText =
            Math.ceil(current + increment);


            setTimeout(updateCounter,20);

        }

        else{

            counter.innerText = target;

        }


    };


    updateCounter();


});



// ================= SIDEBAR ACTIVE EFFECT ================= //

const menuItems = document.querySelectorAll(".menu li a");


menuItems.forEach(item=>{


    item.addEventListener("click",()=>{


        menuItems.forEach(link=>{

            link.parentElement.classList.remove("active");

        });


        item.parentElement.classList.add("active");


    });


});



// ================= NOTIFICATION ANIMATION ================= //

const notifications =
document.querySelectorAll(".notification");


notifications.forEach(notification=>{


    notification.addEventListener("mouseenter",()=>{


        notification.style.transform =
        "scale(1.12)";


    });


    notification.addEventListener("mouseleave",()=>{


        notification.style.transform =
        "scale(1)";


    });


});



// ================= AI STATUS SIMULATION ================= //

const aiStatus = [

    "Neural Diagnosis Engine Active",

    "Failure Prediction Model Running",

    "Digital Twin Synchronizing",

    "Sensor Network Connected",

    "Predictive Maintenance Updating"

];


let aiIndex = 0;


function updateAIStatus(){


    const elements =
    document.querySelectorAll(".status-online");


    if(elements.length){


        elements.forEach((element)=>{


            element.style.opacity="0.5";


            setTimeout(()=>{


                element.style.opacity="1";


            },300);


        });


    }


    aiIndex++;


    if(aiIndex >= aiStatus.length){

        aiIndex=0;

    }


}


setInterval(updateAIStatus,4000);
/*=========================================================
    DASHBOARD.JS - PART 1B
    CHARTS & ANALYTICS
=========================================================*/


// ================= FAILURE DISTRIBUTION CHART ================= //

const failureCanvas = document.getElementById("failureChart");


if(failureCanvas){


    new Chart(failureCanvas,{

        type:"doughnut",

        data:{

            labels:[

                "Mechanical",

                "Electrical",

                "Brake",

                "HVAC",

                "Door System"

            ],


            datasets:[{

                data:[35,25,20,12,8],

                borderWidth:2

            }]

        },


        options:{


            responsive:true,


            plugins:{


                legend:{


                    position:"bottom",


                    labels:{


                        color:"#d7ecff"


                    }


                }


            }


        }


    });


}




// ================= FAILURE TREND CHART ================= //


const trendCanvas = document.getElementById("trendChart");


if(trendCanvas){


    new Chart(trendCanvas,{


        type:"line",


        data:{


            labels:[

                "Jan",

                "Feb",

                "Mar",

                "Apr",

                "May",

                "Jun"

            ],



            datasets:[{


                label:"Detected Failures",


                data:[

                    18,

                    25,

                    16,

                    32,

                    22,

                    12

                ],


                tension:0.4,


                fill:true


            }]


        },


        options:{


            responsive:true,


            scales:{


                x:{


                    ticks:{


                        color:"#9dc6eb"


                    }


                },


                y:{


                    ticks:{


                        color:"#9dc6eb"


                    }


                }


            },


            plugins:{


                legend:{


                    labels:{


                        color:"#ffffff"


                    }


                }


            }


        }


    });


}




// ================= TABLE ROW ANIMATION ================= //


const tables = document.querySelectorAll("table tbody tr");


tables.forEach((row,index)=>{


    row.style.opacity="0";


    row.style.transform="translateY(20px)";


    setTimeout(()=>{


        row.style.transition="0.5s";


        row.style.opacity="1";


        row.style.transform="translateY(0)";


    },index*120);



});




// ================= DIGITAL TWIN CLICK EVENT ================= //


const coaches = document.querySelectorAll(".coach");


coaches.forEach(coach=>{


    coach.addEventListener("click",()=>{


        coaches.forEach(c=>{


            c.style.boxShadow="none";


        });


        coach.style.boxShadow =
        "0 0 30px #00c8ff";


    });


});




// ================= AI RECOMMENDATION ALERT ================= //


const diagnosisButton =
document.querySelector(".diagnosis-btn");


if(diagnosisButton){


    diagnosisButton.addEventListener("click",()=>{


        alert(

        "AI Diagnosis Started\n\nCoach: VB103\nFailure: Wheel Bearing Vibration\nConfidence: 98.4%"

        );


    });


}




// ================= SEARCH SYSTEM ================= //


const searchInput =
document.querySelector(".global-search input");


if(searchInput){


    searchInput.addEventListener("keyup",()=>{


        let value =
        searchInput.value.toLowerCase();


        const rows =
        document.querySelectorAll("table tbody tr");


        rows.forEach(row=>{


            let text =
            row.innerText.toLowerCase();



            if(text.includes(value)){


                row.style.display="table-row";


            }

            else{


                row.style.display="none";


            }


        });


    });


}
/*=========================================================
    DASHBOARD.JS - PART 1C
    DIGITAL TWIN + TRAIN CONTROL + AI EFFECTS
=========================================================*/


// ================= DIGITAL TWIN HEALTH UPDATE ================= //


const twinCoaches = document.querySelectorAll(".coach");


function randomHealthUpdate(){


    twinCoaches.forEach(coach=>{


        let health =
        Math.floor(Math.random()*15)+85;


        let healthText =
        coach.querySelector("span");


        if(healthText){


            healthText.innerHTML =
            health+"%";


        }


        coach.classList.remove(
            "healthy",
            "warning",
            "danger"
        );


        if(health>=90){


            coach.classList.add("healthy");


        }

        else if(health>=70){


            coach.classList.add("warning");


        }

        else{


            coach.classList.add("danger");


        }


    });


}


setInterval(randomHealthUpdate,10000);




// ================= SENSOR VALUE LIVE UPDATE ================= //


const sensorValues =
document.querySelectorAll(".sensor-box h3");


function updateSensors(){


    sensorValues.forEach((sensor,index)=>{


        let values=[


            Math.floor(Math.random()*10+40)+"°C",

            Math.floor(Math.random()*20+95)+" PSI",

            "Medium",

            Math.floor(Math.random()*15+100)+"V",

            Math.floor(Math.random()*10+90)+"%",

            "Connected",

            "None",

            "GPS OK"


        ];


        if(values[index]){


            sensor.innerHTML =
            values[index];


        }


    });


}


setInterval(updateSensors,6000);




// ================= AI THINKING EFFECT ================= //


const aiMessages =
document.querySelectorAll(".ai-message");


function aiThinking(){


    aiMessages.forEach(message=>{


        message.style.transition=".5s";


        message.style.boxShadow =
        "0 0 25px rgba(0,200,255,.25)";


        setTimeout(()=>{


            message.style.boxShadow="none";


        },1200);


    });


}


setInterval(aiThinking,5000);




// ================= ALERT AUTO UPDATE ================= //


const alerts =
document.querySelectorAll(".alert");


function alertPulse(){


    alerts.forEach(alert=>{


        alert.style.transform="scale(1.02)";


        setTimeout(()=>{


            alert.style.transform="scale(1)";


        },500);



    });


}


setInterval(alertPulse,4000);




// ================= RUNNING TRAIN SPEED CONTROL ================= //


const train =
document.querySelector(".moving-train");


let trainSpeed = 18;


if(train){


    setInterval(()=>{


        trainSpeed--;


        if(trainSpeed<=8){


            trainSpeed=18;


        }


        train.style.animationDuration =
        trainSpeed+"s";


    },15000);



}




// ================= SYSTEM HEALTH RANDOMIZER ================= //


const systemFill =
document.querySelector(".system-fill");


const systemPercent =
document.querySelector(".system-card span");


function systemHealth(){


    if(systemFill && systemPercent){


        let value =
        Math.floor(Math.random()*5)+95;


        systemFill.style.width =
        value+"%";


        systemPercent.innerHTML =
        value+"%";


    }


}


setInterval(systemHealth,8000);




// ================= PAGE LOADING EFFECT ================= //


window.addEventListener("load",()=>{


    document.body.style.opacity="0";


    setTimeout(()=>{


        document.body.style.transition=".8s";


        document.body.style.opacity="1";


    },200);



});




// ================= DARK MODE KEY CONTROL ================= //


document.addEventListener("keydown",(event)=>{


    if(event.key==="d"){


        document.body.classList.toggle(
            "dark-active"
        );


    }


});
/*=========================================================
    DASHBOARD.JS - PART 1D
    AI CHAT + SIMULATION + FINAL FUNCTIONS
=========================================================*/


// ================= AI CHAT SYSTEM ================= //

const chatInput =
document.querySelector(".chat-input input");


const chatButton =
document.querySelector(".chat-input button");


const chatWindow =
document.querySelector(".chat-window");



function sendAIMessage(){


    if(!chatInput || !chatWindow)
        return;


    let message =
    chatInput.value.trim();


    if(message==="")
        return;



    // USER MESSAGE

    let userBox =
    document.createElement("div");


    userBox.className =
    "user-message";


    userBox.innerHTML = `

        <strong>You</strong>

        <p>${message}</p>

    `;


    chatWindow.appendChild(userBox);



    chatInput.value="";



    // AI RESPONSE DELAY


    setTimeout(()=>{


        let response =
        generateAIResponse(message);



        let aiBox =
        document.createElement("div");


        aiBox.className =
        "ai-message";


        aiBox.innerHTML = `

            <strong>AI</strong>

            <p>${response}</p>

        `;



        chatWindow.appendChild(aiBox);



        chatWindow.scrollTop =
        chatWindow.scrollHeight;



    },1200);



}



if(chatButton){


    chatButton.addEventListener(
        "click",
        sendAIMessage
    );


}



if(chatInput){


    chatInput.addEventListener(
        "keypress",
        function(event){


            if(event.key==="Enter"){


                sendAIMessage();


            }


        }
    );


}




// ================= AI RESPONSE ENGINE ================= //


function generateAIResponse(question){


    question =
    question.toLowerCase();



    if(question.includes("failure")){


        return "AI detected possible component degradation. Running root cause analysis and failure propagation simulation.";


    }


    else if(question.includes("vb103") || question.includes("coach")){


        return "Coach VB103 shows abnormal vibration pattern. AI confidence: 98.4%. Recommended action: immediate inspection.";


    }


    else if(question.includes("maintenance")){


        return "Predictive maintenance model recommends replacing critical components before operational failure.";


    }


    else if(question.includes("health")){


        return "Current fleet health index is 96%. Most coaches are operating within safe limits.";


    }


    else{


        return "I am analyzing railway digital twin data. Please provide coach ID or failure type for detailed diagnosis.";


    }


}




// ================= SIMULATION BUTTON ================= //


const simulationButton =
document.querySelector(".btn-primary");



if(simulationButton){


    simulationButton.addEventListener(
        "click",
        function(e){


            e.preventDefault();



            startSimulation();



        }
    );


}



function startSimulation(){


    let message = document.createElement("div");


    message.className =
    "ai-message";


    message.innerHTML = `

        <strong>AI Simulator</strong>

        <p>

        Failure simulation initialized...

        <br>

        Loading digital twin model...

        <br>

        Running component analysis...

        </p>

    `;



    if(chatWindow){


        chatWindow.appendChild(message);


        chatWindow.scrollTop =
        chatWindow.scrollHeight;


    }



    setTimeout(()=>{


        alert(

        "Simulation Completed\n\nFailure: Wheel Bearing Failure\nAI Confidence: 98.4%\nRecommendation Generated"

        );


    },3000);



}




// ================= PAGE SCROLL REVEAL ================= //


const sections =
document.querySelectorAll(
"section,.chart-card,.kpi-card"
);



function reveal(){


    sections.forEach(section=>{


        let position =
        section.getBoundingClientRect()
        .top;



        let screen =
        window.innerHeight;



        if(position < screen-80){


            section.style.opacity="1";

            section.style.transform =
            "translateY(0)";


        }


    });


}



sections.forEach(section=>{


    section.style.opacity="0";


    section.style.transform =
    "translateY(30px)";


    section.style.transition =
    "0.7s";


});



window.addEventListener(
"scroll",
reveal
);


reveal();




// ================= CONSOLE INFO ================= //


console.log(

"AI Railway Coach Failure Simulator v3.0 Loaded Successfully"

);


console.log(

"Digital Twin | AI Diagnosis | Predictive Maintenance Active"

);