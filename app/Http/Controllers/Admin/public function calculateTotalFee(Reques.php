public function calculateTotalFee(Request $request)
    {
        $course_id   = $request->course_id;
        $course_type = $request->course_type;

        $tableMap = [
            '1_regular' => 'btech_fee_structure',
            '1_lateral' => 'btech_lateral_fee',
            '3_regular' => 'diploma_fee_structure',
            '3_lateral' => 'diploma_lateral_fee',
            '2'         => 'mba_fee_structure',
            '4'         => 'plus_two_fee_structure'
        ];

        $key = in_array($course_id, ['2', '4'])
            ? $course_id
            : $course_id . '_' . $course_type;

        if (!isset($tableMap[$key])) {
            return response()->json(['total_fee' => 0]);
        }

        $fee = DB::table($tableMap[$key])->first();

        if (!$fee) {
            return response()->json(['total_fee' => 0]);
        }

        if ($course_id == '4') {
            $totalFee =
                $fee->id_card +
                $fee->anual_fee +
                $fee->exam_fee +
                $fee->certificate_fee +
                $fee->re_admission_fee +
                $fee->form_fill_up_fee +
                $fee->hostel_fee_sc_st +
                $fee->hostel_fee_other;
        } else {
            $totalFee =
                $fee->id_card +
                $fee->anual_fee +
                $fee->exam_fee +
                $fee->back_paper_fee +
                $fee->is_paper_wise +
                $fee->certificate_fee +
                $fee->re_admission_fee +
                $fee->form_fill_up_fee +
                $fee->hostel_fee_sc_st +
                $fee->hostel_fee_other;
        }
        dd($totalFee);

        return response()->json(['total_fee' => $totalFee]);
    }