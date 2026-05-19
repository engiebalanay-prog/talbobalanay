<?php

namespace Database\Seeders;

use App\Models\HealthCategory;
use Illuminate\Database\Seeder;

class HealthCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Dengue',
                'description' => 'Dengue fever caused by dengue virus transmitted by Aedes mosquitoes.',
                'prevention_tips' => [
                    'Remove standing water (pots, tires, buckets) where mosquitoes breed.',
                    'Use mosquito nets or window screens, especially at dawn and dusk.',
                    'Wear long-sleeved shirts and long pants when outdoors.',
                    'Apply insect repellent with DEET on exposed skin.',
                    'Keep your surroundings clean and do community clean-up drives.',
                ],
                'action_steps' => [
                    'Rest and drink plenty of fluids (water, ORS, coconut juice).',
                    'Take paracetamol for fever — DO NOT take aspirin or ibuprofen.',
                    'Monitor for warning signs: severe belly pain, vomiting blood, gum bleeding.',
                    'Go to the nearest health center or hospital immediately if warning signs appear.',
                ],
            ],
            [
                'name'        => 'Tuberculosis',
                'description' => 'Infectious disease caused by Mycobacterium tuberculosis, primarily affecting the lungs.',
                'prevention_tips' => [
                    'Make sure your home has good ventilation and sunlight.',
                    'Cover your mouth and nose when coughing or sneezing.',
                    'Complete the BCG vaccine for infants (prevents severe TB).',
                    'Avoid close contact with known TB patients without protection.',
                    'Eat nutritious food to keep your immune system strong.',
                ],
                'action_steps' => [
                    'Go to your nearest health center immediately for a sputum test.',
                    'Take ALL your TB medications every day without skipping — this is critical.',
                    'Complete the full 6-month treatment even if you feel better after 2 months.',
                    'Wear a mask at home to protect family members.',
                    'Family members should also be tested at the health center.',
                ],
            ],
            [
                'name'        => 'Malnutrition',
                'description' => 'Under-nutrition and micronutrient deficiencies, particularly in children under 5.',
                'prevention_tips' => [
                    'Breastfeed exclusively for the first 6 months of life.',
                    'Introduce complementary foods at 6 months — rice porridge, mashed vegetables, eggs.',
                    'Eat a variety of foods daily: rice/root crops, fruits, vegetables, protein (fish, eggs, beans).',
                    'Enroll children in the Pantawid Pamilya or Supplemental Feeding Programs.',
                    'Bring children under 5 to the health center for regular growth monitoring.',
                ],
                'action_steps' => [
                    'Bring the child to the nearest health center for nutrition assessment immediately.',
                    'Follow the health worker\'s feeding plan — do not skip any prescribed meals.',
                    'Give therapeutic food (e.g. Plumpy\'nut) as directed by the nurse or doctor.',
                    'Treat any underlying illness (diarrhea, worms) that may worsen malnutrition.',
                    'Monitor weight weekly and report any changes to the health center.',
                ],
            ],
            [
                'name'        => 'Hypertension',
                'description' => 'Persistently elevated blood pressure; a major cardiovascular risk factor.',
                'prevention_tips' => [
                    'Reduce salt — limit to 1 teaspoon per day; avoid salty processed foods.',
                    'Eat more fruits and vegetables; reduce fatty and fried foods.',
                    'Exercise at least 30 minutes most days (walking, light stretching).',
                    'Avoid smoking and limit alcohol.',
                    'Manage stress — rest, talk to someone, avoid overwork.',
                ],
                'action_steps' => [
                    'Visit the health center for blood pressure monitoring regularly.',
                    'Take prescribed blood pressure medication every day, never skip.',
                    'Do not stop medication even if you feel fine — hypertension has no symptoms.',
                    'Know the danger signs: severe headache, blurred vision, chest pain — go to hospital immediately.',
                    'Lose weight gradually if overweight; even small reductions lower blood pressure.',
                ],
            ],
            [
                'name'        => 'Diarrhea',
                'description' => 'Acute gastroenteritis; a leading cause of child morbidity in low-resource settings.',
                'prevention_tips' => [
                    'Always wash hands with soap before eating and after using the toilet.',
                    'Drink only clean, boiled, or properly treated water.',
                    'Keep food covered and eat freshly prepared meals.',
                    'Properly dispose of human waste; use clean toilets.',
                    'Breastfeed infants — breast milk protects against diarrheal infections.',
                ],
                'action_steps' => [
                    'Start Oral Rehydration Solution (ORS) immediately — mix 1 sachet in 1 liter of clean water.',
                    'Drink small sips frequently, especially for children (a teaspoon every few minutes).',
                    'Continue to eat soft, easily digestible food — do NOT stop eating.',
                    'Go to the health center if diarrhea lasts more than 2 days, if there is blood, or if the person cannot keep fluids down.',
                    'For children: watch for sunken eyes, dry mouth, no tears — these are signs of dangerous dehydration.',
                ],
            ],
        ];

        // Default DSS thresholds per category (moderate_min, high_min, critical_min)
        // Based on localized PHC guidelines — admin can override via the Decision Support page.
        $thresholds = [
            'Dengue'        => ['moderate' => 5,  'high' => 15, 'critical' => 30],
            'Tuberculosis'  => ['moderate' => 3,  'high' => 10, 'critical' => 20],
            'Malnutrition'  => ['moderate' => 5,  'high' => 15, 'critical' => 25],
            'Hypertension'  => ['moderate' => 10, 'high' => 30, 'critical' => 50],
            'Diarrhea'      => ['moderate' => 5,  'high' => 15, 'critical' => 30],
        ];

        foreach ($categories as $category) {
            $category['dss_thresholds'] = $thresholds[$category['name']] ?? ['moderate' => 5, 'high' => 15, 'critical' => 30];

            HealthCategory::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
