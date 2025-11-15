<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Submission</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>

    <div class="container mt-5">
        <h1>Product Submission</h1>

        ---
        
        ## 📝 Input Form

        <div class="card mb-4">
            <div class="card-header">Input Product Data</div>
            <div class="card-body">
                <form id="productForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="product_name" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="product_name" name="product_name" required>
                        </div>
                        <div class="col-md-4">
                            <label for="quantity" class="form-label">Quantity in stock</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" required min="1">
                        </div>
                        <div class="col-md-4">
                            <label for="price_per_item" class="form-label">Price per item</label>
                            <input type="number" class="form-control" id="price_per_item" name="price_per_item" required min="0.01" step="0.01">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Submit Data</button>
                </form>
            </div>
        </div>
        
        ---
        
        ## 📊 Submitted Products Table

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity in stock</th>
                        <th>Price per item</th>
                        <th>Datetime submitted</th>
                        <th>Total value number</th>
                    </tr>
                </thead>
                <tbody id="productTableBody">
                    </tbody>
                <tfoot>
                    <tr class="table-dark">
                        <td colspan="4" class="text-end fw-bold">Grand Total Value:</td>
                        <td id="grandTotal" class="fw-bold">0.00</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    ---

    ## ⚙️ AJAX and Dynamic Logic

    <script>
        // CRITICAL: Set up CSRF token for all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // --- 1. Function to Load and Render Data ---
        function loadData() {
            $.ajax({
                url: '{{ route('product.data') }}',
                method: 'GET',
                success: function(response) {
                    let html = '';
                    let products = response.products;
                    
                    // Sort by Datetime Submitted (newest first)
                    products.sort((a, b) => new Date(b.datetime_submitted) - new Date(a.datetime_submitted)); 

                    // Build Table Rows
                    products.forEach(function(product) {
                        // Ensure price and total_value are treated as numbers for display
                        const price = parseFloat(product.price);
                        const total_value = parseFloat(product.total_value);

                        html += `
                            <tr>
                                <td>${product.name}</td>
                                <td>${product.quantity}</td>
                                <td>$${price.toFixed(2)}</td>
                                <td>${product.datetime_submitted}</td>
                                <td>$${total_value.toFixed(2)}</td>
                            </tr>
                        `;
                    });

                    // Update the table body and grand total
                    $('#productTableBody').html(html);
                    $('#grandTotal').text(`$${response.grand_total.toFixed(2)}`);
                },
                error: function(xhr) {
                    console.error("Error loading data:", xhr);
                }
            });
        }

        // --- 2. Handle Form Submission ---
        $('#productForm').on('submit', function(e) {
            e.preventDefault(); // Stop the default form submission

            let formData = $(this).serialize(); // Serialize form data

            $.ajax({
                url: '{{ route('product.store') }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    // Clear the form after success
                    $('#productForm')[0].reset();
                    
                    // Reload the data table
                    loadData();
                    // Optional: show a small success alert
                    // alert('Product successfully added!'); 
                },
                error: function(xhr) {
                    // Handle validation or server errors
                    alert('An error occurred during submission. Check console for details.');
                    console.error('Submission error:', xhr.responseText);
                }
            });
        });

        // --- 3. Initial Load ---
        $(document).ready(function() {
            loadData(); // Load data when the page first loads
        });

    </script>

</body>
</html>