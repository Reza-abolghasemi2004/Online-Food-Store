<?php

// app/Observers/SurveyObserver.php
namespace App\Observers;

use App\Models\{Survey, Menu};

class SurveyObserver
{
    public function created(Survey $survey){ $this->recalc($survey->menu_id); }
    public function updated(Survey $survey){ $this->recalc($survey->menu_id); }
    public function deleted(Survey $survey){ $this->recalc($survey->menu_id); }

    protected function recalc($menuId)
    {
        $avg = \App\Models\Survey::where('menu_id',$menuId)->avg('rating') ?: 0;
        Menu::where('id',$menuId)->update(['avg_rating'=>round($avg,2)]);
    }
}
