<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * In the PISA content the right answer was B in 66 of 108 questions, and in 9
 * of the 12 of the final exam (Daniel, 2026-11-15: "para que no salga siempre
 * B"). The seed file now spreads them over A-D; here the PISA questions already
 * loaded take its order - the printed exam and its answer key follow it, while
 * online each student gets their own order (AcademyController::item). A
 * question whose options were changed in the admin panel is left as it is.
 */
return new class extends Migration {
    public function up()
    {
        $file = database_path('seeders/data/pisa_practice_content.json');
        $category = DB::table('curriculum_categories')->where('is_pisa_practice', true)->value('id');
        if (!$category || !is_file($file)) {
            return;
        }
        $content = json_decode(file_get_contents($file), true);

        foreach (array_merge($content['practice'], [$content['real_exam']]) as $unit) {
            $item = DB::table('curriculum_items')->where('category_id', $category)->where('title', $unit['title'])->value('id');
            foreach ($item ? $unit['questions'] : [] as $q) {
                $question = DB::table('curriculum_questions')->where('item_id', $item)->where('question_text', $q['question'])->value('id');
                $options = DB::table('curriculum_question_options')->where('question_id', $question)->pluck('id', 'option_text');
                if (!$question || $options->count() !== count($q['options']) || $options->keys()->diff($q['options'])->isNotEmpty()) {
                    continue;
                }
                foreach ($q['options'] as $i => $text) {
                    DB::table('curriculum_question_options')->where('id', $options[$text])->update(['sort_order' => $i + 1]);
                }
            }
        }
    }

    public function down()
    {
        // the old order isn't needed back: grading goes by the answer, never by its place
    }
};
