let paysAfricains=document.getElementsByTagName("path")

for(let i=0; i<paysAfricains.length; i++){
    let pays=paysAfricains[i]

    pays.addEventListener("mouseover", (e)=>{
        console.log(pays.dataset.title)
        placeInfobulle(e)
        infobulle.innerText=pays.dataset.title
        infobulle.style.transform="translate(30px, 10%) rotateY(0deg)"
    })

    pays.addEventListener("mouseout", ()=>{
        infobulle.style.transform="translate(0, 0) rotateY(180deg)"
    })

    pays.addEventListener("mousemove", (e)=>{
        placeInfobulle(e)
    })
}

function placeInfobulle(event){
    infobulle.style.left=`${event.clientX}px`
    infobulle.style.top=`${event.clientY}px`
}