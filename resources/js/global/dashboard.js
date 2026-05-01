import Chart from 'chart.js/auto';
document.addEventListener('DOMContentLoaded', function() {

    // --- Sidebar functionality (no changes needed) ---
    const sidebarExpendButton = document.querySelector('.expend-sidebar-btn');
    if (sidebarExpendButton) {
        sidebarExpendButton.addEventListener('click', function() {
            console.log("clicked")
            document.querySelector('.dashboard-sidebar').classList.toggle('active');
        });
    }

    // --- CORRECTION 1: Fully implemented tab functionality ---
    const tabButtons = document.querySelectorAll('.tab-btn');
    const serviceItems = document.querySelectorAll('.service-items');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            // 1. De-activate all buttons first
            tabButtons.forEach(btn => btn.classList.remove('active'));
            // 2. Activate the clicked button
            button.classList.add('active');

            const target = button.dataset.target;

            // 3. De-activate all content panes
            serviceItems.forEach(item => {
                item.classList.remove('active');
            });
            
            // 4. Activate the correct content pane(s)
            if (target === 'all-services') {
                // If "All" is clicked, show all service item containers
                serviceItems.forEach(item => item.classList.add('active'));
            } else {
                // Otherwise, find the specific one and activate it
                const targetContent = document.querySelector(`.service-items[data-tab="${target}"]`);
                if (targetContent) {
                    targetContent.classList.add('active');
                }
            }
        });
    });

    // --- CORRECTION 2: Fully implemented service history panel functionality ---

   const serviceHistoryPanel = document.querySelector('.service-history');

    if (serviceHistoryPanel) {
        const closeBtn = serviceHistoryPanel.querySelector('.close-cta');
        const viewDetailsButtons = document.querySelectorAll('.view-details-btn');

        // Panel close button
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                if (serviceHistoryPanel.classList.contains('active')) {
                    serviceHistoryPanel.classList.remove('active');
                    serviceHistoryPanel.classList.add('closing');
                    setTimeout(() => {
                        serviceHistoryPanel.classList.remove('closing');
                        // Hide all history items when closing
                        document.querySelectorAll('.history-status').forEach(item => {
                            item.style.display = 'none';
                        });
                    }, 300); // Match CSS transition duration
                }
            });
        }

        // Attach click listener to each "View Details" button
        viewDetailsButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault(); // Prevents the link from navigating to "#"

                // Get data from the button's data-* attributes
                const serviceId = button.dataset.serviceId;
                const serviceName = button.dataset.serviceName;
                const serviceType = button.dataset.serviceType;

                // Hide all history items
                document.querySelectorAll('.history-status').forEach(item => {
                    item.style.display = 'none';
                });

                // Show the specific history item
                const targetHistoryItem = document.getElementById(`history-status-${serviceId}`);
                if (targetHistoryItem) {
                    targetHistoryItem.style.display = 'block';
                }

                // Update panel title and type
                const panelTitle = targetHistoryItem.querySelector('#history-service-name');
                const panelTag = targetHistoryItem.querySelector('#history-service-type');
                if (panelTitle) panelTitle.textContent = serviceName;
                if (panelTag) panelTag.textContent = serviceType;

                // Optionally, fetch additional history data via AJAX
                // Example: fetchAndDisplayHistory(historyUrl);

                // Show the panel
                if (!serviceHistoryPanel.classList.contains('active')) {
                    serviceHistoryPanel.classList.remove('closing');
                    serviceHistoryPanel.classList.add('active');
                }
            });
        });
    }
});

// Check if chart element exists before initializing
// Check if chart element exists before initializing
const chartElement = document.getElementById('myChart');
if (chartElement) {
  const ctx = chartElement.getContext('2d');
  const myChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: JSON.parse(chartElement.dataset.chart).labels,
      datasets: [{
        data: JSON.parse(chartElement.dataset.chart).datasets,
        borderWidth: 0,
        cutout: '50%'
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: true,
          position: 'top',
          align: 'start', // 👈 Left align
          labels: {
            padding: 20,
            usePointStyle: true,
            pointStyle: 'circle',
            font: {
              size: 12
            }
          }
        }
      }
    }
  });
}