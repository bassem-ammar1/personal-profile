
const stepValue=document.getElementById("step");

const value=document.getElementById("value");

let step=1;
let count=0;

displayCounter();

function incrementCounter(){
    count+=step;
    displayCounter();
}

function decrementCounter(){
    count-=step;
    displayCounter();
}

function resetCounter(){
    count=0;
    displayCounter();
}
function setStep(){
    const stepInput=stepValue.value;
     step=parseInt(stepInput);
}
function displayCounter(){
      value.innerText=count;
}
function toggleTheme(){
    if(document.body.classList.contains("dark-theme")){
        document.body.classList.remove("dark-theme");
        document.body.classList.add("light-theme");
    }else{
        if(document.body.classList.contains("light-theme")){
        document.body.classList.remove("light-theme");
        document.body.classList.add("dark-theme");
    }
}
}