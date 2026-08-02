@extends('admin.layout.layout')

@section('content')

    <section class="content home">

        <div class="block-header">
            <div class="row clearfix">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Fee Structure
                        <small class="text-muted">Add Multiple Fee Items</small>
                    </h2>
                </div>
            </div>
        </div>

        <div class="card shadow-lg" style="border-radius: 12px;">
            <div class="header" style="background:#ff8fa3; color:white; border-radius:12px 12px 0 0;">
                <h3 class="m-0 p-3"><i class="zmdi zmdi-collection-plus"></i> Add Fee Items</h3>
            </div>

            <div class="body p-4">
                <form action="{{ route('fee-structure.store') }}" method="POST">
                    @csrf

                    {{-- SELECT COURSE --}}
                    <div class="mb-4">
                        <label><strong>Select Course *</strong></label>
                        <select name="course_id" class="form-control" required>
                            <option value="">-- Select Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- MULTIPLE FEE ROWS --}}
                    <div id="fee_rows">

                        {{-- FIRST TEMPLATE ROW --}}
                        <div class="row fee-row mb-4 p-3"
                            style="border:1px solid #eee; border-radius:10px; background:#fafafa;">

                            <div class="col-md-4 mb-3">
                                <label>Fee Type *</label>
                                <select name="fee_type[]" class="form-control fee-type" required>
                                    <option value="">-- Select Fee Type --</option>
                                    <option value="annual_fee">Annual Fee</option>
                                    <option value="exam_fee">Exam Fee</option>
                                    <option value="back_paper">Back Paper Fee</option>
                                    <option value="certificate_fee">Certificate Fee</option>
                                    <option value="re_admission">Re-Admission Fee</option>
                                    <option value="form_fillup">Form Fill-up Fee</option>
                                    <option value="hostel_fee">Hostel Fee</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label>Level</label>
                                <select name="level[]" class="form-control">
                                    <option value="">--</option>
                                    <option value="regular">Regular</option>
                                    <option value="lateral">Lateral</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label>Branch</label>
                                <input type="text" name="branch[]" class="form-control"
                                    placeholder="Civil / Mechanical / etc">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Year/Sem</label>
                                <input type="number" name="academic_year[]" class="form-control" placeholder="1–6">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Item Name</label>
                                <input type="text" name="item_name[]" class="form-control" placeholder="Optional">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Amount *</label>
                                <input type="number" name="amount[]" class="form-control amount" required>
                            </div>

                            {{-- HOSTEL CATEGORY --}}
                            <div class="col-md-3 mb-3 hostel-category-box d-none">
                                <label>Hostel Category *</label>
                                <select class="form-control hostel-category">
                                    <option value="">-- Select --</option>
                                    <option value="general">General</option>
                                    <option value="scst">SC/ST</option>
                                    <option value="daywise">Day Wise</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Extra JSON</label>
                                <input type="text" name="extra[]" class="form-control extra-json"
                                    placeholder='{"category":"general"}'>
                            </div>

                            <div class="col-md-12 text-right">
                                <button type="button" class="btn btn-danger btn-sm removeRow">
                                    <i class="zmdi zmdi-delete"></i> Remove
                                </button>
                            </div>

                        </div>

                    </div>

                    {{-- ADD ROW BUTTON --}}
                    <button type="button" id="addRow" class="btn btn-success">
                        <i class="zmdi zmdi-plus"></i> Add More Fees
                    </button>

                    {{-- SUBMIT --}}
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg" style="padding:10px 40px; border-radius:30px;">
                            <i class="zmdi zmdi-check"></i> Save All Fees
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- ⭐ FULL WORKING SCRIPT --}}
    <script>
        $(document).ready(function () {

            // Create dynamic fee row
            function newFeeRow() {
                return `
            <div class="row fee-row mb-4 p-3"
                style="border:1px solid #eee; border-radius:10px; background:#fafafa;">

                <div class="col-md-4 mb-3">
                    <label>Fee Type *</label>
                    <select name="fee_type[]" class="form-control fee-type" required>
                        <option value="">-- Select Fee Type --</option>
                        <option value="annual_fee">Annual Fee</option>
                        <option value="exam_fee">Exam Fee</option>
                        <option value="back_paper">Back Paper Fee</option>
                        <option value="certificate_fee">Certificate Fee</option>
                        <option value="re_admission">Re-Admission Fee</option>
                        <option value="form_fillup">Form Fill-up Fee</option>
                        <option value="hostel_fee">Hostel Fee</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Level</label>
                    <select name="level[]" class="form-control">
                        <option value="">--</option>
                        <option value="regular">Regular</option>
                        <option value="lateral">Lateral</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Branch</label>
                    <input type="text" name="branch[]" class="form-control"
                           placeholder="Civil / Mechanical / etc">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Year/Sem</label>
                    <input type="number" name="academic_year[]" class="form-control" placeholder="1–6">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Item Name</label>
                    <input type="text" name="item_name[]" class="form-control" placeholder="Optional">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Amount *</label>
                    <input type="number" name="amount[]" class="form-control amount" required>
                </div>

                {{-- Hostel category --}}
                <div class="col-md-3 mb-3 hostel-category-box d-none">
                    <label>Hostel Category *</label>
                    <select class="form-control hostel-category">
                        <option value="">-- Select --</option>
                        <option value="general">General</option>
                        <option value="scst">SC/ST</option>
                        <option value="daywise">Day Wise</option>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Extra JSON</label>
                    <input type="text" name="extra[]" class="form-control extra-json" placeholder="">
                </div>

                <div class="col-md-12 text-right">
                    <button type="button" class="btn btn-danger btn-sm removeRow">
                        <i class="zmdi zmdi-delete"></i> Remove
                    </button>
                </div>

            </div>`;
            }

            // Add row
            $('#addRow').on('click', function () {
                $('#fee_rows').append(newFeeRow());
            });

            // Remove row
            $(document).on('click', '.removeRow', function () {
                if ($('.fee-row').length > 1) {
                    $(this).closest('.fee-row').remove();
                }
            });

            // Show hostel category when hostel fee type selected
            $(document).on('change', '.fee-type', function () {
                let row = $(this).closest('.fee-row');

                if ($(this).val() === 'hostel_fee') {
                    row.find('.hostel-category-box').removeClass('d-none');
                } else {
                    row.find('.hostel-category-box').addClass('d-none');
                    row.find('.extra-json').val('');
                }
            });

            // Fill extra JSON automatically when hostel category selected
            $(document).on('change', '.hostel-category', function () {
                let row = $(this).closest('.fee-row');
                let category = $(this).val();
                let json = {};

                if (category === "general") {
                    json = { category: "general", duration: "monthly" };
                }
                if (category === "scst") {
                    json = { category: "scst", duration: "monthly" };
                }
                if (category === "daywise") {
                    json = { category: "daywise", per_day: 150, duration: "daily" };
                }

                row.find('.extra-json').val(JSON.stringify(json));
            });

        });
    </script>

@endsection
