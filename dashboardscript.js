        // 1. Initialisation du Graphique avec Chart.js
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Création d'un gradient pour le graphique
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(56, 189, 248, 0.5)'); // Couleur accent
        gradient.addColorStop(1, 'rgba(56, 189, 248, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Voyageurs',
                    data: [120, 190, 150, 220, 280, 350, 310],
                    borderColor: '#38bdf8',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#38bdf8',
                    pointRadius: 4
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { display: false } },
                    y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                }
            }
        });

        // 2. Gestion dynamique du formulaire (Ajout de trajet sans rechargement)
        document.getElementById('tripForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Récupération des valeurs
            const depart = document.getElementById('depInput').value;
            const arrivee = document.getElementById('arrInput').value;
            const driver = document.getElementById('driverInput').value || 'Inconnu';
            const time = document.getElementById('timeInput').value;

            // Création de la nouvelle ligne HTML
            const newRow = `
                <tr style="animation: fadeIn 0.5s">
                    <td>
                        <div class="d-flex flex-column">
                            <span class="text-white fw-medium">${depart} ➝ ${arrivee}</span>
                            <small style="font-size: 0.75rem;">Bus #GV-${Math.floor(Math.random()*900)+100}</small>
                        </div>
                    </td>
                    <td>${driver}</td>
                    <td>${time}</td>
                    <td>
                        <div class="progress" style="height: 6px; width: 80px; background: rgba(255,255,255,0.1);">
                            <div class="progress-bar bg-info" style="width: 0%"></div>
                        </div>
                        <small>0/70</small>
                    </td>
                    <td><span class="badge badge-soft-warning">En attente</span></td>
                </tr>
            `;

            // Injection dans le tableau
            const tbody = document.getElementById('tripsTableBody');
            tbody.insertAdjacentHTML('afterbegin', newRow);

            // Fermeture du modal et reset
            const modalEl = document.getElementById('addTripModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();
            this.reset();
            
            // Petit effet visuel console
            console.log("Nouveau trajet ajouté pour Global Voyage");
        });