const dropdown = document.querySelector(".dropdown_pro");
const btnDrop = document.querySelector(".bloc-top_pro");


let toggleIndex = 0;

btnDrop.addEventListener('click', () => {

    // console.log(dropdown.scrollHeight);

    if(toggleIndex === 0){
        dropdown.style.height = `${dropdown.scrollHeight}px`;
        toggleIndex++;
    } else {
        dropdown.style.height = `${btnDrop.scrollHeight}px`;
        toggleIndex--;
    }

})