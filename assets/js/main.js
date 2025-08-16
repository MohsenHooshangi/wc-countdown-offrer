function countDown(date) {

    var countDownDate = new Date(date).getTime();

    var startTimer = setInterval(function () {
        var now = new Date().getTime();
        var distance = countDownDate - now;

        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);
        /*$('#countdown').*/
        document.getElementById("cdt-countdown").innerHTML =
                "<div class='cdt-days'><span>"+ days + "</span><span>روز</span></div>" +
            "<div class='cdt-hours'><span>"+ hours + "</span><span>ساعت</span></div>" +
            "<div class='cdt-minutes'><span>"+ minutes + "</span><span>دقیقه</span></div>" +
            "<div class='cdt-seconds'><span>"+ seconds + "</span><span>ثانیه</span></div>";

        if(distance <0){
            clearInterval(startTimer);
            document.getElementById("cdt-countdown").innerHTML = "<p class='expired-countdown'>جشنواره به پایان رسیده است!</p>";
        }
    }, 1000)
}