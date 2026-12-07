<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

/**
 * Starting set for the equipment gallery.
 *
 * The photographs live in `public/images/site/equipment`. Re-running the
 * seeder only fills gaps: an item the client already edited is never
 * overwritten, and an item the client deleted stays deleted.
 */
class GallerySeeder extends Seeder
{
    /**
     * @var array<int, array{title: string, category: string, description: string, image: string}>
     */
    public const ITEMS = [
        [
            'title' => 'Multi-Parameter Patient Monitor',
            'category' => 'Patient Monitoring',
            'description' => 'Bedside monitor for continuous heart rate, SpO2, blood pressure, respiration and temperature surveillance with configurable clinical alarms.',
            'image' => 'images/site/equipment/patient-monitor.jpg',
        ],
        [
            'title' => 'ICU Monitoring Station',
            'category' => 'Patient Monitoring',
            'description' => 'Continuous monitoring for critically ill patients, with central-station networking so a single desk can watch multiple beds.',
            'image' => 'images/site/equipment/icu-monitoring.jpg',
        ],
        [
            'title' => 'Neonatal Incubator',
            'category' => 'Maternal & Newborn Care',
            'description' => 'Closed thermal care for preterm and low-birth-weight babies, with humidity control and observation access for clinical staff.',
            'image' => 'images/site/equipment/neonatal-incubator.jpg',
        ],
        [
            'title' => 'Phototherapy Unit',
            'category' => 'Maternal & Newborn Care',
            'description' => 'LED phototherapy for neonatal jaundice, delivered in the incubator or bassinet without interrupting thermal care.',
            'image' => 'images/site/equipment/phototherapy-unit.jpg',
        ],
        [
            'title' => 'Diagnostic Ultrasound System',
            'category' => 'Diagnostic Imaging',
            'description' => 'Shared-service ultrasound for obstetric, abdominal and general diagnostic scanning, with a trolley-mounted console for ward use.',
            'image' => 'images/site/equipment/ultrasound-machine.jpg',
        ],
        [
            'title' => 'Point-of-Care Ultrasound',
            'category' => 'Diagnostic Imaging',
            'description' => 'Compact scanner for bedside assessment and rapid clinical decisions in theatre, labour ward and the emergency unit.',
            'image' => 'images/site/equipment/ultrasound-scanner.jpg',
        ],
        [
            'title' => 'Digital X-Ray Room',
            'category' => 'Diagnostic Imaging',
            'description' => 'Radiography room fit-out covering the generator, table, tube stand, shielding and the workstation the images are read on.',
            'image' => 'images/site/equipment/xray-room.jpg',
        ],
        [
            'title' => 'MRI Scanner Installation',
            'category' => 'Diagnostic Imaging',
            'description' => 'Advanced cross-sectional imaging, supplied with room planning, power conditioning and radiographer training.',
            'image' => 'images/site/equipment/mri-scanner.jpg',
        ],
        [
            'title' => 'Critical Care Bed',
            'category' => 'Critical Care',
            'description' => 'Electric ICU bed with position control, side rails and the accessory rails that monitors, pumps and ventilation trolleys mount to.',
            'image' => 'images/site/equipment/icu-bed.jpg',
        ],
        [
            'title' => 'Ward Bed & Headwall',
            'category' => 'Critical Care',
            'description' => 'General ward beds with patient monitoring points, nurse call and bedside lighting planned as part of the ward layout.',
            'image' => 'images/site/equipment/hospital-ward.jpg',
        ],
        [
            'title' => 'Surgical Lighting',
            'category' => 'Critical Care',
            'description' => 'Ceiling-mounted LED operating theatre lights with shadow-free illumination, depth control and low heat output.',
            'image' => 'images/site/equipment/surgical-lights.jpg',
        ],
        [
            'title' => 'Infusion & Syringe Pumps',
            'category' => 'Critical Care',
            'description' => 'Volumetric infusion and syringe pumps for accurate drug and fluid delivery, with occlusion and dose-error alarms.',
            'image' => 'images/site/equipment/infusion-pump.jpg',
        ],
        [
            'title' => 'Oxygen Cylinders & Regulators',
            'category' => 'Medical Gas & Infrastructure',
            'description' => 'Oxygen cylinders, regulators and flowmeters for units awaiting piped gas, plus the refilling plan that keeps them in service.',
            'image' => 'images/site/equipment/oxygen-cylinders.jpg',
        ],
        [
            'title' => 'Medical Gas Pipeline Outlets',
            'category' => 'Medical Gas & Infrastructure',
            'description' => 'Ward and theatre wall outlets for oxygen, medical air, vacuum and nitrous oxide, installed and pressure-tested to standard.',
            'image' => 'images/site/equipment/medical-gas-outlet.jpg',
        ],
        [
            'title' => 'Laboratory Microscopy & Diagnostics',
            'category' => 'Laboratory',
            'description' => 'Microscopy and bench diagnostics for routine haematology, microbiology and malaria testing in hospital laboratories.',
            'image' => 'images/site/equipment/lab-microscope.jpg',
        ],
        [
            'title' => 'Biomedical Service & Maintenance',
            'category' => 'Service & Support',
            'description' => 'Preventive servicing, calibration, spare parts and biomedical training, so installed equipment stays in clinical use.',
            'image' => 'images/site/equipment/biomedical-maintenance.jpg',
        ],
    ];

    public function run(): void
    {
        foreach (self::ITEMS as $index => $item) {
            GalleryItem::firstOrCreate(
                ['title' => $item['title']],
                $item + ['sort_order' => $index + 1, 'is_published' => true]
            );
        }
    }
}
