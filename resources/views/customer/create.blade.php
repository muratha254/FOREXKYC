@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-plus"></i> Create Customers </h5>
</div>
@endsection

@section('content')

<div class="row">
	<div class="col-sm-6">
		<div class="card mb-3">
			<div class="card-body">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
		<form action="{{url('/')}}/customer" method="POST" enctype="multipart/form-data" id="customerForm">
			@csrf
			<div class="form-row">
			<div class="form-group col-sm-4">
				<label>First Name <span class="text-danger">*</span></label>
				<input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror" required>
			</div>
			<div class="form-group col-sm-4">
				<label>Middle Name</label>
				<input type="text" name="middle_name" value="{{ old('middle_name') }}" class="form-control @error('middle_name') is-invalid @enderror">
			</div>
			<div class="form-group col-sm-4">
				<label>Last Name <span class="text-danger">*</span></label>
				<input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required>
			</div>
			</div>

			<div class="form-group">
				<label>Email</label>
				<input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Phone <span class="text-danger">*</span></label>
				<input type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
			</div>
			<div class="form-group">
				<label>Occupation <span class="text-danger">*</span></label>
				@include('includes/occupations-full')
			</div>
			<div class="form-row">
				<legend style="font-size: 16px; margin-left: 10px;">ID DOCUMENT</legend>
			<div class="form-group col-sm-4">
        		<label>Type <span class="text-danger">*</span></label>
        		<select name="type" class="form-control @error('type') is-invalid @enderror" required>
        			<option value="">Select ID Type</option>
        			<option>National ID</option>
        			<option>Military ID</option>
        			<option>Passport</option>
        			<option>Refugee Card</option>
        		</select>
        	</div>
        	<div class="form-group col-sm-4">
        		<label>Number</label>
        		<input type="text" name="number" value="{{ old('number') }}" class="form-control @error('number') is-invalid @enderror">
        	</div>
        	<div class="form-group col-sm-4">
        		<label>Attach Scan <span class="text-danger" id="scanRequired" style="display:none;">*</span></label>
        		<input type="file" name="file" class="form-control-file @error('file') is-invalid @enderror" accept=".jpeg,.jpg,.png,.bmp,.pdf">
        		<small class="form-text text-muted">Required when ID Number is provided. Accepted: JPEG, PNG, BMP, PDF (Max: 10MB)</small>
        	</div>
			</div>
			<div class="form-group">
				<label>Address</label>
				<textarea name="address" class="form-control @error('address') is-invalid @enderror">
					{{ old('address') }}
				</textarea>
			</div>
			<div class="form-group">
				<label>Comment</label>
				<textarea name="comment" value="{{ old('comment') }}" class="form-control @error('comment') is-invalid @enderror"></textarea>
			</div>
			@if(config('app.local') == true)
			<input type="hidden" name="local" value="1">
			@endif

			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-warning"> <i class="fa fa-save"></i> Save </button>
			</div>
		</form>
	</div>
</div>
	</div>
</div>
@endsection

@section('css')
<style>
    .text-danger {
        font-weight: bold;
    }
    
    .form-control:required {
        border-left: 3px solid #007bff;
    }
    
    .form-control.is-invalid {
        border-left: 3px solid #dc3545;
    }
    
    .form-control.is-valid {
        border-left: 3px solid #28a745;
    }
    
    .alert {
        margin-bottom: 20px;
    }
    
    .form-control-file {
        padding: 4px 8px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        background-color: #fff;
    }
    
    .form-control-file.is-invalid {
        border-color: #dc3545;
    }
    
    input[data-required="true"] {
        border-left: 3px solid #007bff;
    }
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Add real-time validation feedback
    $('#customerForm input[required], #customerForm select[required]').on('blur', function() {
        validateField($(this));
    });

    // Handle ID number input to show/hide scan requirement
    $('input[name="number"]').on('input', function() {
        const idNumber = $(this).val().trim();
        const scanRequired = $('#scanRequired');
        const fileInput = $('input[name="file"]');
        
        if (idNumber) {
            scanRequired.show();
            fileInput.attr('data-required', 'true');
        } else {
            scanRequired.hide();
            fileInput.removeAttr('data-required');
            clearFieldError(fileInput);
        }
    });

    // Form submission validation
    $('#customerForm').on('submit', function(e) {
        let isValid = true;
        let firstInvalidField = null;

        // Validate all required fields
        $(this).find('input[required], select[required]').each(function() {
            if (!validateField($(this))) {
                isValid = false;
                if (firstInvalidField === null) {
                    firstInvalidField = $(this);
                }
            }
        });

        // Validate conditionally required file field
        const fileInput = $('input[name="file"]');
        const idNumber = $('input[name="number"]').val().trim();
        
        if (idNumber && fileInput.attr('data-required')) {
            if (!validateFileField(fileInput)) {
                isValid = false;
                if (firstInvalidField === null) {
                    firstInvalidField = fileInput;
                }
            }
        }

        // Validate email format if provided
        const emailField = $('input[name="email"]');
        if (emailField.val() && !isValidEmail(emailField.val())) {
            showFieldError(emailField, 'Please enter a valid email address');
            isValid = false;
            if (firstInvalidField === null) {
                firstInvalidField = emailField;
            }
        }

        // Validate phone format
        const phoneField = $('input[name="phone"]');
        if (phoneField.val() && !isValidPhone(phoneField.val())) {
            showFieldError(phoneField, 'Please enter a valid phone number');
            isValid = false;
            if (firstInvalidField === null) {
                firstInvalidField = phoneField;
            }
        }

        if (!isValid) {
            e.preventDefault();
            
            // Show summary alert with specific message for scan requirement
            let alertMessage = 'Please fill in all required fields correctly before saving.';
            if (idNumber && !fileInput[0].files.length) {
                alertMessage = 'ID scan attachment is required when ID Number is provided. Please attach a scan before saving.';
            }
            showAlert('danger', alertMessage);
            
            // Focus on first invalid field
            if (firstInvalidField) {
                firstInvalidField.focus();
                $('html, body').animate({
                    scrollTop: firstInvalidField.offset().top - 100
                }, 500);
            }
        }
    });

    function validateField($field) {
        const fieldName = $field.attr('name');
        const fieldValue = $field.val().trim();
        
        // Clear previous error
        clearFieldError($field);

        if ($field.prop('required') && !fieldValue) {
            showFieldError($field, 'This field is required');
            return false;
        }

        return true;
    }

    function validateFileField($field) {
        // Clear previous error
        clearFieldError($field);

        const files = $field[0].files;
        if (!files || files.length === 0) {
            showFieldError($field, 'Scan attachment is required when ID Number is provided');
            return false;
        }

        const file = files[0];
        const maxSize = 10 * 1024 * 1024; // 10MB
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/bmp', 'application/pdf'];

        if (file.size > maxSize) {
            showFieldError($field, 'File size must be less than 10MB');
            return false;
        }

        if (!allowedTypes.includes(file.type)) {
            showFieldError($field, 'File must be JPEG, PNG, BMP, or PDF format');
            return false;
        }

        return true;
    }

    function showFieldError($field, message) {
        $field.addClass('is-invalid');
        
        // Remove existing error message
        $field.siblings('.invalid-feedback').remove();
        
        // Add error message
        $field.after('<div class="invalid-feedback">' + message + '</div>');
    }

    function clearFieldError($field) {
        $field.removeClass('is-invalid');
        $field.siblings('.invalid-feedback').remove();
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidPhone(phone) {
        // Basic phone validation - adjust regex as needed for your region
        const phoneRegex = /^[\+]?[\d\s\-\(\)]{8,15}$/;
        return phoneRegex.test(phone);
    }

    function showAlert(type, message) {
        // Remove existing alerts
        $('.alert').remove();
        
        // Add new alert
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;
        
        $('.card-body').prepend(alertHtml);
    }
});
</script>
@endsection