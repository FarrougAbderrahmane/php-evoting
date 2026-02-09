const body = document.querySelector("body"),
      modeToggle = body.querySelector(".mode-toggle");
      sidebar = body.querySelector("nav");
      sidebarToggle = body.querySelector(".sidebar-toggle");



let getStatus = localStorage.getItem("status");
if(getStatus && getStatus ==="close"){
    sidebar.classList.toggle("close");
}
sidebarToggle.addEventListener("click", () => {
    sidebar.classList.toggle("close");
    if(sidebar.classList.contains("close")){
        localStorage.setItem("status", "close");
    }else{
        localStorage.setItem("status", "open");
    }
})

function delete_voter(event){
    location.href = "delete.php?id="+event;
}

// valid table time
let projectBtn = document.querySelector('.post_project'),
    name_candidate = document.querySelector('.name'),
     form_project = document.querySelector('#form_project'),
     img_project = document.querySelector('.img_project'),
     close_project = document.querySelector('#close_project'),
     open_project = document.querySelector('#open_project'),
     all = document.querySelector('.all');
form_project.onsubmit = (e)=>{
        e.preventDefault();
}   
open_project.onclick =()=>{
    document.querySelector('.project').style.display="block";
    all.style.opacity=".3";
}   
close_project.onclick =()=>{
    document.querySelector('.project').style.display="none";
    all.style.opacity="1";
} 
projectBtn.onclick =()=>{
if(name_candidate.value!=""){
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "add_candidate.php", true);
        xhr.onload = ()=>{
            if(xhr.readyState == XMLHttpRequest.DONE){
                if(xhr.status === 200){
                    let data = xhr.response;
                    location.reload();
                }
            }
        }  
        let formData =new FormData(form_project);
        xhr.send(formData); 
    } 
} 