const PREFIX="new SW version"

// Installation de la nouvelle version du service worker
self.addEventListener("install", (event)=>{
    console.log("Service Worker installé!")
    self.skipWaiting()
    event.waitUntil(
        (async()=>{
            const cache= await caches.open(PREFIX)
            cache.add(new Request("offline.html"))
            cache.add(new Request("images/ITP-offline.svg"))
            cache.add(new Request("images/offline.png"))
        })()
    )
})

// Activation de la nouvelle version du service worker
self.addEventListener("activate", ()=>{
    clients.claim()
    console.log("Service Worker désormais actif!")
})


self.addEventListener("fetch", (event)=>{
    console.log("Fetching : "+event.request.url+" Mode : "+event.request.mode)

    // Interception des fetch en mode de navigation
    if(event.request.mode==="navigate"){
        event.respondWith(
            // Il s'agit d'une promesse
            (async ()=>{

                // On vérifie si l'appareil est dans le réseau(Internet)
                try {
                    const preloadResponse= await event.preloadResponse

                    // On vérifie si les réponses de navigation ont déjà été préloadés
                    if(preloadResponse){
                        return preloadResponse
                    }

                    // Dans ce cas on laisse le navigateur faire son travail en retournant la requête pour traitement
                    return await fetch(event.request)

                // Dans le cas contraire cela ne marchera pas et on capture l'exception
                } catch (e) {

                    // On renvoi un contenu de page en hors réseau
                    // on récupère la page qu'on a stocké dans le  cache lors de l'installation du service worker
                    const cache= await caches.open(PREFIX)
                    return await cache.match("offline.html")

                    // return new Response("Salut le monde...C'est Deb Josh!")
                }

            })() // On appelle directement la promesse
        )
    }

})