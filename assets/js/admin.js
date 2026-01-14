// Admin JavaScript

$(document).ready(function() {
    $('#add-product-form').submit(function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: '../ajax/add_product.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                if (data.success) {
                    $('#message').html('<div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px;">Product added successfully!</div>');
                    $('#add-product-form')[0].reset();
                } else {
                    $('#message').html('<div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px;">Error adding product.</div>');
                }
            }
        });
    });
});