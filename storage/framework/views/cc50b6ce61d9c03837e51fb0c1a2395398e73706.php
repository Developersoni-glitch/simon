

<?php $__env->startSection('title', 'Book Appointment'); ?>

<?php $__env->startSection('content'); ?>



    <div class="book-section" style="background:url('<?php echo e(asset('frontend/images/bookbg.png')); ?>');">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="booking-card">

                        <h2 class="booking-title">Book Appointment</h2>

                        <p class="booking-subtitle">
                            Complete the form below to schedule your appointment.
                        </p>

                        
                        <form action="<?php echo e(route('appointment.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>

                            <div class="row">

                                <!-- Name -->
                                <div class="col-md-6 mb-3">
                                    
                                    <input type="text" name="patient_name" class="form-control"
                                        placeholder="Enter your full name" value="<?php echo e(old('patient_name')); ?>"
                                        pattern="[A-Za-z\s]+" title="Only letters allowed" required>
                                </div>

                                <!-- Phone -->
                                <div class="col-md-6 mb-3">
                                    

                                    <div class="input-group">
                                        <span class="input-group-text">CA +1</span>

                                        <input type="text" name="patient_phone" class="form-control" maxlength="10"
                                            pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                            placeholder=" 4165551234" value="<?php echo e(old('patient_phone')); ?>" required>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-12 mb-3">
                                    
                                    <input type="email" name="patient_email" class="form-control"
                                        placeholder="Enter your email address" value="<?php echo e(old('patient_email')); ?>" required>
                                </div>

                                <!-- Message -->
                                <div class="col-md-12 mb-4">
                                    
                                    <textarea name="notes" rows="5" class="form-control"
                                        placeholder="Tell us how we can help you or describe your requirements..."><?php echo e(old('notes')); ?></textarea>
                                </div>

                                <!-- Button -->
                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn-book">
                                        Submit Request
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>

                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if(session('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: "<?php echo e(session('success')); ?>"
                });
            });
        </script>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/frontend/appointment/book.blade.php ENDPATH**/ ?>