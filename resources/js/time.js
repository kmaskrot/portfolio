export function timer(timerElement) {
    setInterval(() => {
        let today = new Date();
        const dd = String(today.getDate()).padStart(2, '0');
        const mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
        const yyyy = today.getFullYear();

        const hour = today.getHours() +':'+ today.getMinutes()
        today = dd + '/' + mm  + '/' + yyyy;
        timerElement.innerHTML = hour + ' CEST' + '<br>' + today;
    }, 1000)

}
