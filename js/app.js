// Get Sidebar 
const sidebar = document.getElementById('sidebar'); 

// Get Open Toggle And Close Toggle 
const openToggle = document.getElementById('openToggle'); 
const closeToggle = document.getElementById('closeToggle');

// Toggle Listener 
openToggle.addEventListener('click' , (e) => {
    e.preventDefault(); 

    if(sidebar.classList.contains('hidden')) { 
        // Remove Class
        sidebar.classList.remove('hidden' , 'animate__fadeOutRight'); 

        // Add Class
        sidebar.classList.add('animate__fadeInRight');   
    }
}); 

if(closeToggle) {
    closeToggle.addEventListener('click' , (e) => {
        e.preventDefault(); 

        // Remove Class 
        sidebar.classList.remove('animate__fadeInRight'); 

        // Add Class
        sidebar.classList.add('animate__fadeOutRight'); 
        sidebar.addEventListener('animationend' , () => {
            sidebar.classList.add('hidden'); 
        },{once : true}); 
    }); 
}