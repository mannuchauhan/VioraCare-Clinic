<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\ClinicFee;
class DatabaseSeeder extends Seeder {public function run():void{ $rows=[['General consultation','Consultation',500],['Follow-up consultation','Consultation',300],['Specialist consultation','Consultation',800],['Basic dressing','Procedure',250],['Injection administration','Procedure',150],['Complete blood count (CBC)','Diagnostic',450],['Blood glucose (Fasting)','Diagnostic',100],['Lipid profile','Diagnostic',650],['Thyroid profile (T3/T4/TSH)','Diagnostic',550],['Urine routine','Diagnostic',180],['Chest X-Ray','Imaging',600],['Ultrasound (USG)','Imaging',1200]]; foreach($rows as $r) ClinicFee::firstOrCreate(['service_name'=>$r[0]],['category'=>$r[1],'price'=>$r[2],'is_active'=>true]); }}
