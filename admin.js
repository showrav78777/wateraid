// Admin Portal Handler
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterType = document.getElementById('filterType');

    // Load registrations on page load
    loadRegistrations();

    // Search functionality
    searchInput.addEventListener('input', function() {
        loadRegistrations();
    });

    // Filter functionality
    filterType.addEventListener('change', function() {
        loadRegistrations();
    });

    async function loadRegistrations() {
        try {
            const searchTerm = searchInput.value.trim();
            const filterValue = filterType.value;

            const response = await fetch(`api/get_registrations.php?search=${encodeURIComponent(searchTerm)}&filter=${encodeURIComponent(filterValue)}`);
            const result = await response.json();

            if (result.success) {
                updateStatistics(result.statistics);
                displayRegistrations(result.registrations);
            } else {
                console.error('Error loading registrations:', result.message);
                displayRegistrations([]);
            }
        } catch (error) {
            console.error('Error:', error);
            displayRegistrations([]);
        }
    }

    function updateStatistics(stats) {
        document.getElementById('totalRegistrations').textContent = stats.total || 0;
        document.getElementById('generalCount').textContent = stats.general || 0;
        document.getElementById('studentCount').textContent = stats.students || 0;
        document.getElementById('speakerCount').textContent = stats.speakers || 0;
    }

    function displayRegistrations(registrations) {
        const listContainer = document.getElementById('registrationsList');

        if (registrations.length === 0) {
            listContainer.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-people text-muted" style="font-size: 5rem;"></i>
                    <p class="text-muted mt-3">No registration found</p>
                </div>
            `;
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Organization</th><th>Type</th><th>Registered</th></tr></thead><tbody>';

        registrations.forEach(reg => {
            const date = new Date(reg.created_at).toLocaleDateString();
            html += `
                <tr>
                    <td>${escapeHtml(reg.full_name)}</td>
                    <td>${escapeHtml(reg.email)}</td>
                    <td>${escapeHtml(reg.phone)}</td>
                    <td>${escapeHtml(reg.organization)}</td>
                    <td><span class="badge bg-primary">${escapeHtml(reg.participation_type)}</span></td>
                    <td>${date}</td>
                </tr>
            `;
        });

        html += '</tbody></table></div>';
        listContainer.innerHTML = html;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});

