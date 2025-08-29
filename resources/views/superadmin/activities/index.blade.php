<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
         body {
        background: #000; /* Solid black background */
        color: #fff;
        min-height: 100vh;
        padding-top: 20px;
        padding-bottom: 50px;
    }
    .activity-card {
        background-color: #2d3748;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    
        .activity-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
        .table-dark {
            background-color: #2d3748;
            border-radius: 10px;
            overflow: hidden;
        }
        .table-dark th {
            background-color: #4a5568;
            color: #e2e8f0;
            border: none;
            padding: 15px;
        }
        .table-dark td {
            border-color: #4a5568;
            padding: 15px;
            vertical-align: middle;
        }
        .pagination .page-link {
            background-color: #4a5568;
            border-color: #2d3748;
            color: #e2e8f0;
        }
        .pagination .page-item.active .page-link {
            background-color: #4299e1;
            border-color: #4299e1;
        }
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h4 {
            color: #4299e1;
            font-weight: 600;
        }
        .no-activities {
            text-align: center;
            padding: 30px;
            color: #a0aec0;
        }
        .bi {
            margin-right: 8px;
        }
        .filter-section {
            background-color: #2d3748;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 text-white">
                <i class="bi bi-clock-history"></i>All Activities
            </h4>
            <div>
               
            </div>
        </div>

    

        <div class="card bg-dark text-white">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-dark mb-0">
                        <thead>
                            <tr>
                                <th><i class="bi bi-person"></i>Actor</th>
                                <th><i class="bi bi-gear"></i>Action</th>
                                <th><i class="bi bi-bullseye"></i>Target</th>
                                <th><i class="bi bi-calendar-event"></i>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Kamal Perera</td>
                                <td>Added new item</td>
                                <td>Smartphones category</td>
                                <td>25 Mar 2023 10:30 AM</td>
                            </tr>
                            <tr>
                                <td>Niroshan Silva</td>
                                <td>Updated sales record</td>
                                <td>Invoice #INV-00234</td>
                                <td>24 Mar 2023 02:15 PM</td>
                            </tr>
                            <tr>
                                <td>Sunil Gunaratne</td>
                                <td>Created user account</td>
                                <td>Rajitha Kumar</td>
                                <td>23 Mar 2023 09:45 AM</td>
                            </tr>
                            <tr>
                                <td>Priyantha Jayasundara</td>
                                <td>Updated item price</td>
                                <td>Laptop - Dell XPS 13</td>
                                <td>22 Mar 2023 04:20 PM</td>
                            </tr>
                            <tr>
                                <td>Malini Abeywikrama</td>
                                <td>Added new supplier</td>
                                <td>Cylon Electronics</td>
                                <td>21 Mar 2023 11:10 AM</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div class="text-muted">Showing 1 to 5 of 28 records</div>
                    <ul class="pagination mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Previous</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">4</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">5</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
$(document).ready(function() {
    // Fetch last 5 activities for dashboard cards
    function loadActivityStats() {
        $.get("{{ route('superadmin.activities.recent') }}", function(data) {
            // Clear table body
            var tbody = $('table tbody');
            tbody.empty();

            if(data.length === 0){
                tbody.append('<tr><td colspan="4" class="text-center text-muted">No activities found</td></tr>');
            } else {
                $.each(data, function(i, activity) {
                    tbody.append(
                        `<tr>
                            <td>${activity.actor}</td>
                            <td>${activity.action}</td>
                            <td>${activity.target}</td>
                            <td>${activity.created_at}</td>
                        </tr>`
                    );
                });
            }

            // Update activity statistics (example: counts based on action type)
            var userCount = data.filter(a => a.action.toLowerCase().includes('user')).length;
            var salesCount = data.filter(a => a.action.toLowerCase().includes('sale')).length;
            var inventoryCount = data.filter(a => a.action.toLowerCase().includes('item') || a.action.toLowerCase().includes('inventory')).length;
            var securityCount = data.filter(a => a.action.toLowerCase().includes('security')).length;

            $('.activity-card').eq(0).find('h4').text(userCount);
            $('.activity-card').eq(1).find('h4').text(salesCount);
            $('.activity-card').eq(2).find('h4').text(inventoryCount);
            $('.activity-card').eq(3).find('h4').text(securityCount);
        });
    }

    // Initial load
    loadActivityStats();

    // Optional: refresh every 30 seconds
    setInterval(loadActivityStats, 30000);
});
</script>

</body>
</html>