// Dashboard Chart.js Example
document.addEventListener("DOMContentLoaded", () => {
  // Students by Department
  const ctx1 = document.getElementById('studentsChart');
  if (ctx1) {
    new Chart(ctx1, {
      type: 'bar',
      data: {
        labels: ['CS', 'Math', 'Physics', 'Business', 'Arts'],
        datasets: [{
          label: 'Students',
          data: [80, 65, 90, 70, 50],
          backgroundColor: 'rgba(13,110,253,0.6)',
          borderRadius: 5
        }]
      },
      options: { plugins: { legend: { display: false } } }
    });
  }

  // Fees chart
  const ctx2 = document.getElementById('feesChart');
  if (ctx2) {
    new Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: ['Paid', 'Pending'],
        datasets: [{
          data: [70, 30],
          backgroundColor: ['#198754', '#dc3545']
        }]
      },
      options: {
        cutout: '70%',
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  }
});
