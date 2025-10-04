function notifyAndroidOfNavigation(page) {
    //alert("navigation happened");
    if (window.AndroidRadneSmeneApp && window.AndroidRadneSmeneApp.onSpaNavigation) {
        window.AndroidRadneSmeneApp.onSpaNavigation(page);
    }
}



// // Call this function whenever your SPA changes the route
// // For example, if you use pushState:
// window.addEventListener('popstate', notifyAndroidOfNavigation);


