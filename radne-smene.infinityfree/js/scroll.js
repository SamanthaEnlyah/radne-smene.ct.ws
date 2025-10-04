

var calledIndex = 0;
$("body").on("click", "[name='smena_od'],[name='smena_do']", function () {
   
       // alert("focus");
    if (!$(this).next().is(":visible")){
        var bodyHeight = parseInt($("body").css("height"));

        var increment = parseInt($(this).closest(".card-view").css("height"));

        bodyHeight += increment;

        $("body").css("height", bodyHeight + "px");
        window.scrollBy(0, 175);
    }
        
    // $(this)[0].scrollIntoView({
    //     behavior: "smooth", // or "auto"
    //     block: "start"      // aligns the top of the element with the top of the viewport
    // });    

   
    
    //calledIndex++;
    //alert("loop: " + calledIndex);  
    // if (calledIndex > 0) return;
    // var id = $(this).attr("id");
    
    // var dan = id.replaceAll("vreme", "");
    // dan = dan.replaceAll("Od", "").toLowerCase();
    // var ponudjene_smene = "smene_" + dan + "_od";
    // var p = $("#" + ponudjene_smene);
    // //alert(p.attr("id"));
    // p.css("display", "block");
    // p.css("position", "fixed");
    // getShiftsListing(p);
    
});

// $("body").on("click", ".link", function () {
//     // alert("link");
//     // var menuheight = parseInt($("#navbar_menu").css("height"));
//     // alert(menuheight);
//     // window.scrollBy(0, menuheight);

//     //$("#navbar_menu").scrollTop($("#navbar_menu").scrollTop() + menuheight);
//     alert("you clicked on link");
//     $("#content")[0].scrollIntoView({
//         behavior: "smooth", // or "auto"
//         block: "start"      // aligns the top of the element with the top of the viewport
//     });
// });
$("body").on("click", "[name='smena_od']", function () {

    if ($(this).attr("id") == "vremePonOd") {
        $(this)[0].scrollIntoView({
            behavior: "smooth", // or "auto"
            block: "start"      // aligns the top of the element with the top of the viewport
        });   
    }
    else {
        $(this).parent().parent().prev().children().first().next().next().children().first("[name='smena_od']")[0].scrollIntoView({
            behavior: "smooth", // or "auto"
            block: "start"      // aligns the top of the element with the top of the viewport
        });
    }

//  setTimeout(() => {
//         window.scrollBy(0, -50);
//     }, 500); 
});