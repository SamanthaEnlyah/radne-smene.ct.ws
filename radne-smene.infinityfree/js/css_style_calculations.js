function calculateWidthOfDatesInPortrait() {
    var maxWidth = findMaxWidth();
    setDateToWidth(maxWidth);
}

function findMaxWidth() {
    var maxWidth = 0;
    $(".date").each(function () {
        if ($(this).css("width") > maxWidth) maxWidth = $(this).css("width");
    });
    return maxWidth;
}

function setDateToWidth(maxWidth) {
    $(".date").css("width", maxWidth);
}