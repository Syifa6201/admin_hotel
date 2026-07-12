document.addEventListener("DOMContentLoaded", function () {

    const booking = document.getElementById("bookingChart");

    if (booking) {
        new Chart(booking, {
            type: "line",
            data: {
                labels: ["Jan","Feb","Mar","Apr","Mei","Jun","Jul"],
                datasets: [{
                    label: "Reservasi",
                    data: [45,55,48,65,75,68,80],
                    borderColor: "#2563eb",
                    backgroundColor: "rgba(37,99,235,.15)",
                    fill: true,
                    tension: .4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    const income = document.getElementById("incomeChart");

    if (income) {
        new Chart(income, {
            type: "bar",
            data: {
                labels: ["Jan","Feb","Mar","Apr","Mei","Jun","Jul"],
                datasets: [{
                    label: "Pendapatan",
                    data: [45,52,47,65,70,66,78],
                    backgroundColor: "#16a34a"
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

});