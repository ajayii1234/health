<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CmsSeeder::class);
        $this->call(GallerySeeder::class);

        Admin::updateOrCreate(
            ['email' => 'info@ebukamgormedtech.com.ng'],
            [
                'name' => 'Ebukamgor MedTech Admin',
                'password' => Hash::make('Ebukamgor2026'),
            ]
        );

        BlogPost::firstOrCreate(
            ['slug' => 'neonatal-hypothermia-first-hours'],
            [
                'title' => 'Neonatal Hypothermia: Why The First Hours Decide The Outcome',
                'excerpt' => 'Heat loss is one of the most preventable causes of newborn death. What delivery rooms and newborn units in low-resource settings can do about it.',
                'body' => "Newborns lose heat faster than adults and have far less capacity to compensate for it. In the first hours after birth, a drop in core temperature increases the risk of respiratory distress, hypoglycaemia, infection and death. Yet neonatal hypothermia remains one of the most preventable causes of newborn mortality, particularly in facilities where power supply, staffing and specialist cover cannot be assumed.\n\nThe clinical response has three parts: prevent heat loss, detect it early, and act before the newborn deteriorates. Warm chains, skin-to-skin care and delayed bathing are essential, but they depend on staff being present and monitoring continuously.\n\nThis is where technology earns its place. A device that maintains thermal stability while continuously tracking vital signs gives a clinical team warning before a baby crashes, not after. That is the design brief behind the MedThermo Box: thermal care and monitoring in one unit, battery-backed for facilities with unstable power.\n\nImproving newborn survival is not only about buying equipment. It is about equipment that fits the room, the workflow and the staffing reality of the facility it is installed in. That is the standard we hold our deployments to.",
                'image_url' => 'images/site/newborn-care.jpg',
                'published' => true,
            ]
        );

        BlogPost::firstOrCreate(
            ['slug' => 'nafdac-registration-medical-devices'],
            [
                'title' => 'What NAFDAC Registration Actually Requires For A Medical Device',
                'excerpt' => 'Product registration, listing, import permits and documentation: the regulatory pathway that decides whether a device can legally reach a Nigerian hospital.',
                'body' => "For manufacturers entering Nigeria, regulatory approval is usually the step that determines the commercial timeline. A device that cannot be legally imported and distributed cannot be sold, however strong its clinical case.\n\nIn practice the pathway involves establishing the product's regulatory classification, providing manufacturer documentation and quality evidence, securing product registration or listing with NAFDAC, and obtaining import permits for each shipment. Documentation requirements vary by risk class, and deficiencies in the dossier are the most common cause of delay.\n\nThis is why we treat regulatory work as a core capability rather than an administrative afterthought. Our regulatory and compliance office manages registration, listing, permits and the associated documentation as part of the deployment &mdash; because a facility's procurement plan is only real once the product can legally arrive.\n\nPractical advice for partners: start the regulatory work before you start commercial discussions. The clinical evaluation and the registration dossier should be prepared in parallel, not sequentially.",
                'image_url' => 'images/site/physician-desk.jpg',
                'published' => true,
            ]
        );

        BlogPost::firstOrCreate(
            ['slug' => 'why-health-information-systems-fail'],
            [
                'title' => 'Why Health Information Systems Fail In African Hospitals',
                'excerpt' => 'Most digital health projects do not fail on technology. They fail on workflow, data quality, power, connectivity and the absence of an owner after go-live.',
                'body' => "Hospital digitalisation is often sold as a software decision. In practice it is an operational one. Systems that fail typically fail for predictable reasons.\n\nFirst, the workflow problem. Software designed for a different health system forces staff to work around it, and workarounds become the real process. Second, data quality: if nobody owns coding standards and completeness, reporting becomes unreliable and management stops trusting the dashboards. Third, infrastructure: servers, power and connectivity must be planned, not assumed. Fourth, ownership: a system with no named internal owner deteriorates the moment the vendor's implementation team leaves.\n\nA deployment that lasts is one where records, reports and clinical workflows are configured for the facility's actual process, where staff are trained to competency rather than attendance, and where there is a support pathway after go-live.\n\nWe plan digital health deployments around these four failure modes, and we build the support agreement into the project from the start.",
                'image_url' => 'images/site/digital-health.jpg',
                'published' => true,
            ]
        );

        BlogPost::firstOrCreate(
            ['slug' => 'nigeria-japan-healthcare-collaboration'],
            [
                'title' => 'Nigeria–Japan Collaboration: Bringing Healthcare Technology To Africa',
                'excerpt' => 'Japanese medical technology is advanced, durable and well suited to African operating conditions. What it needs is a credible local partner.',
                'body' => "Japan has built one of the world's most effective health systems, supported by a medical device industry known for durability, precision and serviceability. Those characteristics matter enormously in African facilities, where equipment has to cope with voltage variation, dust, heat and limited specialist maintenance.\n\nWhat Japanese manufacturers often lack is local presence: regulatory knowledge, clinical relationships, procurement experience and after-sales capability in the market they want to enter. That gap is exactly where a local partner creates value.\n\nEbukamgor MedTech Ltd positions itself at that intersection. We facilitate collaboration between Japanese healthcare technology companies and the Nigerian and wider African market, handling regulatory approvals, clinical introduction, installation, training and ongoing support.\n\nOur interest is not a one-off import. It is technology transfer: building the capability to install, maintain and eventually assemble these technologies locally, so the investment compounds in the health system rather than leaving with the shipment.",
                'image_url' => 'images/site/doctor-tablet.jpg',
                'published' => true,
            ]
        );
    }
}
