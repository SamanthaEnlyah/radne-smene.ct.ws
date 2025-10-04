function sendScreenshotToAndroid(screenshotimage, filename) { //
    //alert("sending screenshot to android");
    try {
        if (window.AndroidRadneSmeneScreenshotApp && window.AndroidRadneSmeneScreenshotApp.saveScreenshot) {
           // alert(typeof window); // Should be "object" if available
            //alert(typeof window.AndroidRadneSmeneScreenshotApp?.saveScreenshot); // Should be "function" if available
           
            
            //alert("if entered in saveScreenshottoandroid in js");
            window.AndroidRadneSmeneScreenshotApp.saveScreenshot(screenshotimage, filename);
           // alert("savescreenshot on android done");
           // alert("screenshot saved");
        } else {
            alert("Android method does not exist.");
        }
    } catch (e) {
        alert(e.message);
    }
}


function notifyAndroidAppAboutLogin() {
    try {
        if (window.AndroidRadneSmeneAuthenticationApp && window.AndroidRadneSmeneAuthenticationApp.onUserLoggedIn) {
            // alert(typeof window); // Should be "object" if available
            //alert(typeof window.AndroidRadneSmeneApp?.onUserLoggedIn); // Should be "function" if available
            var korisnikid = getCookie("korisnikid");
            var username = getCookie("username");
            window.AndroidRadneSmeneAuthenticationApp.onUserLoggedIn(korisnikid, username);
        }
    } catch (e) {
        alert(e.message);
    }
}

function notifyAndroidAppAboutLogout() {
    try {
        if (window.AndroidRadneSmeneAuthenticationApp && window.AndroidRadneSmeneAuthenticationApp.onUserLoggedIn) {
            // alert(typeof window); // Should be "object" if available
            //alert(typeof window.AndroidRadneSmeneApp?.onUserLoggedIn); // Should be "function" if available
            
            window.AndroidRadneSmeneAuthenticationApp.onUserLogout();
        }
    } catch (e) {
        alert(e.message);
    }
}