<?php

namespace App\Support;

/**
 * Default copy for every editable page block.
 *
 * This is the single source of truth used for three things:
 *  - seeding the CMS on install,
 *  - restoring a page to its original content from the admin area,
 *  - rendering a fallback when a block has not been created yet.
 */
class CmsDefaults
{
    /**
     * @return array<string, array{title: string, meta_title?: string, meta_description?: string, sort: int, blocks: array<int, array<string, string>>}>
     */
    public static function pages(): array
    {
        return [
            'home' => [
                'title' => 'Home',
                'meta_title' => 'Ebukamgor MedTech Ltd | Medical Devices & Digital Health in Africa',
                'meta_description' => 'Ebukamgor MedTech Ltd is a healthcare and medical technology company improving health outcomes through innovative medical devices, digital health solutions, healthcare partnerships and strategic healthcare investment across Nigeria and Africa.',
                'sort' => 1,
                'blocks' => [
                    ['key' => 'hero_1_image', 'label' => 'Hero slide 1 image', 'type' => 'image', 'group' => 'Hero slider', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'hero_1_tag', 'label' => 'Hero slide 1 tagline', 'type' => 'text', 'group' => 'Hero slider', 'value' => 'BRIDGING INNOVATION. IMPROVING LIVES.'],
                    ['key' => 'hero_1_title', 'label' => 'Hero slide 1 heading', 'type' => 'textarea', 'group' => 'Hero slider', 'value' => "Medical Technology\nThat Reaches The Patient"],
                    ['key' => 'hero_1_text', 'label' => 'Hero slide 1 text', 'type' => 'textarea', 'group' => 'Hero slider', 'value' => 'Ebukamgor MedTech Ltd is a healthcare and medical technology company improving health outcomes through innovative medical devices, digital health solutions, healthcare partnerships and strategic healthcare investment.'],
                    ['key' => 'hero_2_image', 'label' => 'Hero slide 2 image', 'type' => 'image', 'group' => 'Hero slider', 'value' => 'images/site/newborn-care.jpg'],
                    ['key' => 'hero_2_tag', 'label' => 'Hero slide 2 tagline', 'type' => 'text', 'group' => 'Hero slider', 'value' => 'FLAGSHIP SOLUTION · MEDTHERMO BOX'],
                    ['key' => 'hero_2_title', 'label' => 'Hero slide 2 heading', 'type' => 'textarea', 'group' => 'Hero slider', 'value' => "Protecting Newborns\nIn Their First Hours"],
                    ['key' => 'hero_2_text', 'label' => 'Hero slide 2 text', 'type' => 'textarea', 'group' => 'Hero slider', 'value' => 'Our MedThermo Box combines neonatal thermal care with continuous vital-sign monitoring, built for delivery rooms, newborn units and primary health centres with limited infrastructure.'],
                    ['key' => 'hero_3_image', 'label' => 'Hero slide 3 image', 'type' => 'image', 'group' => 'Hero slider', 'value' => 'images/site/community-health.jpg'],
                    ['key' => 'hero_3_tag', 'label' => 'Hero slide 3 tagline', 'type' => 'text', 'group' => 'Hero slider', 'value' => 'NIGERIA – JAPAN COLLABORATION'],
                    ['key' => 'hero_3_title', 'label' => 'Hero slide 3 heading', 'type' => 'textarea', 'group' => 'Hero slider', 'value' => "End-To-End Healthcare\nTechnology Deployment"],
                    ['key' => 'hero_3_text', 'label' => 'Hero slide 3 text', 'type' => 'textarea', 'group' => 'Hero slider', 'value' => 'We facilitate collaboration between Japanese healthcare technology companies and the Nigerian and African market, supporting technology transfer, infrastructure development and sustainable healthcare investment.'],

                    ['key' => 'about_image_main', 'label' => 'About image (large)', 'type' => 'image', 'group' => 'About company', 'value' => 'images/site/community-outreach.jpg'],
                    ['key' => 'about_image_small', 'label' => 'About image (small overlay)', 'type' => 'image', 'group' => 'About company', 'value' => 'images/site/doctor-portrait.jpg'],
                    ['key' => 'about_subtitle', 'label' => 'About eyebrow', 'type' => 'text', 'group' => 'About company', 'value' => 'ABOUT EBUKAMGOR MEDTECH LTD'],
                    ['key' => 'about_title', 'label' => 'About heading', 'type' => 'textarea', 'group' => 'About company', 'value' => "Bridging The Gap Between\nAdvanced Technology & Underserved Systems"],
                    ['key' => 'about_text', 'label' => 'About paragraph', 'type' => 'textarea', 'group' => 'About company', 'value' => 'We exist to close the distance between advanced healthcare technologies and health systems that need them most — particularly in Nigeria and across Africa. We identify, introduce and support the adoption of medical devices and digital health platforms that measurably improve patient outcomes.'],
                    ['key' => 'about_feature_1', 'label' => 'About feature 1', 'type' => 'text', 'group' => 'About company', 'value' => 'Clinician-Led Sourcing'],
                    ['key' => 'about_feature_2', 'label' => 'About feature 2', 'type' => 'text', 'group' => 'About company', 'value' => 'Medical Device Deployment'],
                    ['key' => 'about_feature_3', 'label' => 'About feature 3', 'type' => 'text', 'group' => 'About company', 'value' => 'Digital Health Implementation'],
                    ['key' => 'about_feature_4', 'label' => 'About feature 4', 'type' => 'text', 'group' => 'About company', 'value' => 'Regulatory & Compliance Support'],

                    ['key' => 'focus_heading', 'label' => 'Focus areas heading', 'type' => 'text', 'group' => 'Core areas of focus', 'value' => 'Where We Concentrate Our Effort'],
                    ['key' => 'focus_intro', 'label' => 'Focus areas intro', 'type' => 'textarea', 'group' => 'Core areas of focus', 'value' => 'Six connected areas of work that move healthcare technology from a purchase order to a working part of clinical care.'],

                    ['key' => 'flagship_image', 'label' => 'Flagship image', 'type' => 'image', 'group' => 'Flagship product', 'value' => 'images/site/newborn-care.jpg'],
                    ['key' => 'flagship_badge_value', 'label' => 'Badge value', 'type' => 'text', 'group' => 'Flagship product', 'value' => '24/7'],
                    ['key' => 'flagship_badge_label', 'label' => 'Badge label', 'type' => 'text', 'group' => 'Flagship product', 'value' => 'Neonatal Thermal Protection'],
                    ['key' => 'flagship_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'group' => 'Flagship product', 'value' => 'FLAGSHIP PRODUCT'],
                    ['key' => 'flagship_title', 'label' => 'Product name', 'type' => 'text', 'group' => 'Flagship product', 'value' => 'MedThermo Box'],
                    ['key' => 'flagship_text', 'label' => 'Product paragraph', 'type' => 'textarea', 'group' => 'Flagship product', 'value' => 'Heat loss is one of the most preventable causes of newborn death. The MedThermo Box keeps newborns warm while continuously tracking the vital signs that tell a clinical team when a baby is deteriorating — designed for delivery rooms and newborn units where reliable power and specialist cover cannot be assumed.'],

                    ['key' => 'products_heading', 'label' => 'Products heading', 'type' => 'text', 'group' => 'Products & solutions', 'value' => 'Technologies We Introduce & Support'],
                    ['key' => 'products_intro', 'label' => 'Products intro', 'type' => 'textarea', 'group' => 'Products & solutions', 'value' => 'We identify and introduce impactful healthcare technologies into emerging markets — then stay to install, train and maintain them.'],

                    ['key' => 'process_heading', 'label' => 'Process heading', 'type' => 'text', 'group' => 'Our process', 'value' => 'How We Take Technology Into Service'],
                    ['key' => 'process_intro', 'label' => 'Process intro', 'type' => 'textarea', 'group' => 'Our process', 'value' => 'A structured path from clinical need to a working, maintained and staffed deployment. Every stage is owned end-to-end.'],

                    ['key' => 'market_eyebrow', 'label' => 'Market eyebrow', 'type' => 'text', 'group' => 'Market opportunity', 'value' => 'MARKET OPPORTUNITY'],
                    ['key' => 'market_title', 'label' => 'Market heading', 'type' => 'textarea', 'group' => 'Market opportunity', 'value' => "A Market Of Over 220 Million People\nWith Unmet Clinical Technology Needs"],
                    ['key' => 'market_text', 'label' => 'Market paragraph', 'type' => 'textarea', 'group' => 'Market opportunity', 'value' => 'Hospitals, primary health centres, donor programmes and public health agencies across Nigeria and Africa are investing in monitoring, maternal and newborn care technology.'],

                    ['key' => 'advantages_image', 'label' => 'Advantage image', 'type' => 'image', 'group' => 'Strategic advantage', 'value' => 'images/site/physician-desk.jpg'],
                    ['key' => 'advantages_badge_value', 'label' => 'Badge value', 'type' => 'text', 'group' => 'Strategic advantage', 'value' => 'MD'],
                    ['key' => 'advantages_badge_label', 'label' => 'Badge label', 'type' => 'text', 'group' => 'Strategic advantage', 'value' => 'Medical Doctor-Led'],
                    ['key' => 'advantages_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'group' => 'Strategic advantage', 'value' => 'STRATEGIC ADVANTAGE'],
                    ['key' => 'advantages_title', 'label' => 'Heading', 'type' => 'text', 'group' => 'Strategic advantage', 'value' => 'Why Health Facilities Work With Us'],
                    ['key' => 'advantages_text', 'label' => 'Paragraph', 'type' => 'textarea', 'group' => 'Strategic advantage', 'value' => 'We combine healthcare expertise, public health experience and international collaboration to support the adoption of innovative healthcare technologies.'],

                    ['key' => 'target_heading', 'label' => 'Target market heading', 'type' => 'text', 'group' => 'Target market', 'value' => 'Target Market'],
                    ['key' => 'target_intro', 'label' => 'Target market intro', 'type' => 'textarea', 'group' => 'Target market', 'value' => 'We work with the institutions that carry the weight of care delivery and health system performance.'],

                    ['key' => 'team_heading', 'label' => 'Leadership heading', 'type' => 'text', 'group' => 'Leadership', 'value' => 'Clinicians Leading The Company'],
                    ['key' => 'team_intro', 'label' => 'Leadership intro', 'type' => 'textarea', 'group' => 'Leadership', 'value' => 'A medical doctor-led team built around regulatory, financial and administrative discipline.'],

                    ['key' => 'insights_heading', 'label' => 'Insights heading', 'type' => 'text', 'group' => 'Insights', 'value' => 'From Our Clinical & Technical Desk'],
                    ['key' => 'insights_intro', 'label' => 'Insights intro', 'type' => 'textarea', 'group' => 'Insights', 'value' => 'Notes on medical devices, digital health and health systems strengthening in Nigeria and across Africa.'],

                    ['key' => 'cta_image', 'label' => 'CTA background image', 'type' => 'image', 'group' => 'Call to action', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'cta_eyebrow', 'label' => 'CTA eyebrow', 'type' => 'text', 'group' => 'Call to action', 'value' => 'READY TO GET STARTED?'],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'textarea', 'group' => 'Call to action', 'value' => "Bring Proven Healthcare Technology\nInto Your Facility"],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Tell us about your facility, your patient population and your clinical priorities. We will recommend a technology pathway that fits your infrastructure and your budget.'],
                ],
            ],

            'about' => [
                'title' => 'About Us',
                'meta_title' => 'About Us | Ebukamgor MedTech Ltd',
                'meta_description' => 'Ebukamgor MedTech Ltd is a healthcare and medical technology company bridging advanced healthcare technologies and underserved health systems in Nigeria and Africa.',
                'sort' => 2,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/physician-desk.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'ABOUT THE COMPANY'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Healthcare Expertise,\nTechnology & Delivery"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'Ebukamgor MedTech Ltd is a healthcare and medical technology company focused on improving health outcomes through innovative medical devices, digital health solutions, healthcare partnerships and strategic healthcare investments.'],

                    ['key' => 'story_image_main', 'label' => 'Story image (large)', 'type' => 'image', 'group' => 'Company story', 'value' => 'images/site/community-health.jpg'],
                    ['key' => 'story_image_small', 'label' => 'Story image (small overlay)', 'type' => 'image', 'group' => 'Company story', 'value' => 'images/site/nurse-portrait.jpg'],
                    ['key' => 'story_subtitle', 'label' => 'Story eyebrow', 'type' => 'text', 'group' => 'Company story', 'value' => 'WHO WE ARE'],
                    ['key' => 'story_title', 'label' => 'Story heading', 'type' => 'textarea', 'group' => 'Company story', 'value' => "Bridging The Gap Between Advanced\nHealthcare Technology & Underserved Systems"],
                    ['key' => 'story_text_1', 'label' => 'Story paragraph 1', 'type' => 'textarea', 'group' => 'Company story', 'value' => 'Ebukamgor MedTech Ltd is a healthcare and medical technology company focused on improving health outcomes through innovative medical devices, digital health solutions, healthcare partnerships and strategic healthcare investments. The company aims to bridge the gap between advanced healthcare technologies and underserved healthcare systems, particularly in Nigeria and across Africa.'],
                    ['key' => 'story_text_2', 'label' => 'Story paragraph 2', 'type' => 'textarea', 'group' => 'Company story', 'value' => "We are led by medical doctors and supported by public health, regulatory, finance and administration professionals who have delivered inside Nigeria's health sector. That combination lets us evaluate technology clinically, navigate regulation properly, and support facilities long after installation."],

                    ['key' => 'mission_heading', 'label' => 'Vision & mission heading', 'type' => 'text', 'group' => 'Vision & mission', 'value' => 'What We Are Working Towards'],
                    ['key' => 'values_heading', 'label' => 'Core values heading', 'type' => 'text', 'group' => 'Core values', 'value' => 'Principles That Guide Every Decision'],

                    ['key' => 'advantage_image', 'label' => 'Advantage image', 'type' => 'image', 'group' => 'Strategic advantage', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'advantage_badge_value', 'label' => 'Badge value', 'type' => 'text', 'group' => 'Strategic advantage', 'value' => 'MD'],
                    ['key' => 'advantage_badge_label', 'label' => 'Badge label', 'type' => 'text', 'group' => 'Strategic advantage', 'value' => 'Clinician-Led Company'],
                    ['key' => 'advantage_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'group' => 'Strategic advantage', 'value' => 'STRATEGIC ADVANTAGE'],
                    ['key' => 'advantage_title', 'label' => 'Heading', 'type' => 'text', 'group' => 'Strategic advantage', 'value' => 'Why Health Facilities Work With Us'],
                    ['key' => 'advantage_text', 'label' => 'Paragraph', 'type' => 'textarea', 'group' => 'Strategic advantage', 'value' => 'We combine healthcare expertise, public health experience and international collaboration to support the adoption of innovative healthcare technologies — and we build strong relationships with government agencies, hospitals, healthcare professionals, donors and private sector stakeholders.'],

                    ['key' => 'progress_heading', 'label' => 'Progress heading', 'type' => 'text', 'group' => 'Progress', 'value' => 'What We Have Built So Far'],
                    ['key' => 'progress_intro', 'label' => 'Progress intro', 'type' => 'textarea', 'group' => 'Progress', 'value' => 'A young company moving deliberately: incorporated, branded, partnered internationally and now preparing regulatory approval for its first product lines.'],

                    ['key' => 'international_image', 'label' => 'International collaboration image', 'type' => 'image', 'group' => 'International collaboration', 'value' => 'images/site/community-outreach.jpg'],
                    ['key' => 'international_badge_value', 'label' => 'Badge value', 'type' => 'text', 'group' => 'International collaboration', 'value' => 'JP'],
                    ['key' => 'international_badge_label', 'label' => 'Badge label', 'type' => 'text', 'group' => 'International collaboration', 'value' => 'Japanese Technology Partners'],
                    ['key' => 'international_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'group' => 'International collaboration', 'value' => 'INTERNATIONAL COLLABORATION'],
                    ['key' => 'international_title', 'label' => 'Heading', 'type' => 'text', 'group' => 'International collaboration', 'value' => 'Nigeria–Japan Healthcare Collaboration'],
                    ['key' => 'international_text', 'label' => 'Paragraph', 'type' => 'textarea', 'group' => 'International collaboration', 'value' => 'Ebukamgor MedTech Ltd facilitates collaboration between Japanese healthcare technology companies and the Nigerian and wider African healthcare market, through partnerships that support technology transfer, innovation, healthcare infrastructure development and sustainable healthcare investment.'],

                    ['key' => 'cta_image', 'label' => 'CTA background image', 'type' => 'image', 'group' => 'Call to action', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'cta_eyebrow', 'label' => 'CTA eyebrow', 'type' => 'text', 'group' => 'Call to action', 'value' => 'WORK WITH US'],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'textarea', 'group' => 'Call to action', 'value' => "Let's Improve Outcomes\nIn Your Facility"],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Whether you are equipping a newborn unit, digitising hospital records or introducing a new product line into Nigeria, our team can support the full pathway.'],
                ],
            ],

            'solutions' => [
                'title' => 'Solutions',
                'meta_title' => 'Solutions | Ebukamgor MedTech Ltd',
                'meta_description' => 'Medical device distribution, digital health, healthcare partnerships, maternal and newborn care, consulting and capacity development across Nigeria and Africa.',
                'sort' => 3,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'OUR SOLUTIONS'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Six Areas Of Focus,\nOne Delivery Standard"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'From medical device distribution and digital health to consulting, training and after-sales support — we cover the full pathway from clinical need to a working, maintained system.'],
                    ['key' => 'image_medical-device-distribution', 'label' => 'Image: Medical device distribution', 'type' => 'image', 'group' => 'Solution images', 'value' => 'images/site/community-health.jpg'],
                    ['key' => 'image_digital-health', 'label' => 'Image: Digital health', 'type' => 'image', 'group' => 'Solution images', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'image_healthcare-partnerships', 'label' => 'Image: Healthcare partnerships', 'type' => 'image', 'group' => 'Solution images', 'value' => 'images/site/community-outreach.jpg'],
                    ['key' => 'image_maternal-neonatal-child-health', 'label' => 'Image: Maternal & newborn care', 'type' => 'image', 'group' => 'Solution images', 'value' => 'images/site/newborn-care.jpg'],
                    ['key' => 'image_healthcare-consulting', 'label' => 'Image: Healthcare consulting', 'type' => 'image', 'group' => 'Solution images', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'image_capacity-development', 'label' => 'Image: Capacity development', 'type' => 'image', 'group' => 'Solution images', 'value' => 'images/site/physician-desk.jpg'],
                    ['key' => 'services_heading', 'label' => 'Service lines heading', 'type' => 'text', 'group' => 'Service lines', 'value' => 'Five Service Lines'],
                    ['key' => 'services_intro', 'label' => 'Service lines intro', 'type' => 'textarea', 'group' => 'Service lines', 'value' => 'The commercial structure behind every deployment — so facilities and partners know exactly what they are buying.'],
                    ['key' => 'faq_heading', 'label' => 'FAQ heading', 'type' => 'text', 'group' => 'FAQ', 'value' => 'Working With Ebukamgor MedTech'],
                    ['key' => 'cta_image', 'label' => 'CTA background image', 'type' => 'image', 'group' => 'Call to action', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'cta_eyebrow', 'label' => 'CTA eyebrow', 'type' => 'text', 'group' => 'Call to action', 'value' => 'NEXT STEP'],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'text', 'group' => 'Call to action', 'value' => 'Tell Us About Your Facility'],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Share your clinical priorities, infrastructure constraints and budget envelope. We will come back with a technology pathway and an implementation plan you can act on.'],
                ],
            ],

            'products' => [
                'title' => 'Products & Solutions',
                'meta_title' => 'Products & Solutions | Ebukamgor MedTech Ltd',
                'meta_description' => 'MedThermo Box, Support Monitor, patient monitoring systems, hospital digitalisation, AI-enabled healthcare systems and smart healthcare infrastructure.',
                'sort' => 4,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/physician-desk.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'PRODUCTS & SOLUTIONS'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Healthcare Technologies\nBuilt For Real Facilities"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'We identify and introduce impactful healthcare technologies into emerging markets — then stay to install, train, maintain and support them.'],
                    ['key' => 'image_medthermo-box', 'label' => 'Image: MedThermo Box', 'type' => 'image', 'group' => 'Product images', 'value' => 'images/site/newborn-care.jpg'],
                    ['key' => 'image_support-monitor', 'label' => 'Image: Support Monitor', 'type' => 'image', 'group' => 'Product images', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'image_patient-monitoring-systems', 'label' => 'Image: Patient monitoring', 'type' => 'image', 'group' => 'Product images', 'value' => 'images/site/clinician-ppe.jpg'],
                    ['key' => 'image_digital-health-systems', 'label' => 'Image: Digital health systems', 'type' => 'image', 'group' => 'Product images', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'image_ai-healthcare-systems', 'label' => 'Image: AI healthcare systems', 'type' => 'image', 'group' => 'Product images', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'image_smart-healthcare-infrastructure', 'label' => 'Image: Smart infrastructure', 'type' => 'image', 'group' => 'Product images', 'value' => 'images/site/community-health.jpg'],
                    ['key' => 'support_image', 'label' => 'Support section image', 'type' => 'image', 'group' => 'Support & subscription', 'value' => 'images/site/clinician-ppe.jpg'],
                    ['key' => 'support_badge_value', 'label' => 'Badge value', 'type' => 'text', 'group' => 'Support & subscription', 'value' => '24/7'],
                    ['key' => 'support_badge_label', 'label' => 'Badge label', 'type' => 'text', 'group' => 'Support & subscription', 'value' => 'Service Response'],
                    ['key' => 'support_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'group' => 'Support & subscription', 'value' => 'SUPPORT & SUBSCRIPTION'],
                    ['key' => 'support_heading', 'label' => 'Heading', 'type' => 'text', 'group' => 'Support & subscription', 'value' => 'Technology Only Works If It Keeps Working'],
                    ['key' => 'support_intro', 'label' => 'Paragraph', 'type' => 'textarea', 'group' => 'Support & subscription', 'value' => 'Equipment that is not maintained quietly stops helping patients. Our subscription services give facilities a predictable way to keep devices calibrated, consumables available and software current.'],
                    ['key' => 'faq_heading', 'label' => 'FAQ heading', 'type' => 'text', 'group' => 'FAQ', 'value' => 'Before You Procure'],
                    ['key' => 'cta_image', 'label' => 'CTA background image', 'type' => 'image', 'group' => 'Call to action', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'cta_eyebrow', 'label' => 'CTA eyebrow', 'type' => 'text', 'group' => 'Call to action', 'value' => 'SEE IT IN CONTEXT'],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'text', 'group' => 'Call to action', 'value' => 'Request A Product Demonstration'],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Tell us which product you are evaluating and what you need it to achieve. We will arrange a demonstration, share clinical evidence and outline implementation requirements.'],
                ],
            ],

            'impact' => [
                'title' => 'Impact',
                'meta_title' => 'Impact | Ebukamgor MedTech Ltd',
                'meta_description' => 'Improving neonatal survival, patient monitoring, health systems strengthening and technology transfer across Nigeria and Africa.',
                'sort' => 5,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/community-health.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'OUR IMPACT'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Technology That Changes\nWhat Is Possible In Care"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'We measure our work by what changes for patients and for the health workers caring for them: newborns kept warm, deterioration detected earlier, data that supports decisions, and capability that stays in the country.'],
                    ['key' => 'pillars_heading', 'label' => 'Impact pillars heading', 'type' => 'text', 'group' => 'Impact pillars', 'value' => 'Where We Expect To Move The Needle'],
                    ['key' => 'pillars_intro', 'label' => 'Impact pillars intro', 'type' => 'textarea', 'group' => 'Impact pillars', 'value' => 'Four outcomes we hold ourselves to when introducing any technology into a health system.'],
                    ['key' => 'market_image', 'label' => 'Market section background image', 'type' => 'image', 'group' => 'Market opportunity', 'value' => 'images/site/community-outreach.jpg'],
                    ['key' => 'market_eyebrow', 'label' => 'Market eyebrow', 'type' => 'text', 'group' => 'Market opportunity', 'value' => 'MARKET OPPORTUNITY'],
                    ['key' => 'market_title', 'label' => 'Market heading', 'type' => 'text', 'group' => 'Market opportunity', 'value' => 'The Scale Of The Need'],
                    ['key' => 'market_text', 'label' => 'Market paragraph', 'type' => 'textarea', 'group' => 'Market opportunity', 'value' => 'Nigeria alone has over 220 million people served by a mix of hospitals, primary health centres and donor-supported programmes. Most of that capacity still works without reliable monitoring, digital records or maintained equipment.'],
                    ['key' => 'uhc_image', 'label' => 'UHC image', 'type' => 'image', 'group' => 'UHC alignment', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'uhc_badge_value', 'label' => 'Badge value', 'type' => 'text', 'group' => 'UHC alignment', 'value' => 'UHC'],
                    ['key' => 'uhc_badge_label', 'label' => 'Badge label', 'type' => 'text', 'group' => 'UHC alignment', 'value' => 'Systems Strengthening'],
                    ['key' => 'uhc_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'group' => 'UHC alignment', 'value' => 'SYSTEMS STRENGTHENING'],
                    ['key' => 'uhc_title', 'label' => 'Heading', 'type' => 'textarea', 'group' => 'UHC alignment', 'value' => "Contributing To Universal\nHealth Coverage In Africa"],
                    ['key' => 'uhc_text', 'label' => 'Paragraph', 'type' => 'textarea', 'group' => 'UHC alignment', 'value' => 'Universal Health Coverage depends on facilities that can actually deliver care: working equipment, trained staff, reliable data and a supply chain that keeps them running. Our model is built to strengthen those foundations rather than drop equipment and leave.'],
                    ['key' => 'target_heading', 'label' => 'Target market heading', 'type' => 'text', 'group' => 'Target market', 'value' => 'Target Market'],
                    ['key' => 'target_intro', 'label' => 'Target market intro', 'type' => 'textarea', 'group' => 'Target market', 'value' => 'The institutions where our technology and support have the greatest effect on patient outcomes.'],
                    ['key' => 'cta_image', 'label' => 'CTA background image', 'type' => 'image', 'group' => 'Call to action', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'cta_eyebrow', 'label' => 'CTA eyebrow', 'type' => 'text', 'group' => 'Call to action', 'value' => 'MEASURABLE OUTCOMES'],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'textarea', 'group' => 'Call to action', 'value' => "Let's Define The Outcome\nBefore We Discuss The Device"],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Tell us the clinical problem you are trying to solve — maternal and newborn outcomes, monitoring gaps, data quality or equipment downtime — and we will work backwards to the technology.'],
                ],
            ],

            'team' => [
                'title' => 'Our Team',
                'meta_title' => 'Our Team | Ebukamgor MedTech Ltd',
                'meta_description' => 'A medical doctor-led team combining clinical practice, public health, regulatory compliance, finance and administration.',
                'sort' => 6,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'OUR TEAM'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Clinicians, Regulators\nAnd Operators"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Ebukamgor MedTech Ltd is led by medical doctors and supported by professionals in public health, regulatory compliance, finance and administration — with more than three decades of combined experience across Nigeria's health sector."],
                    ['key' => 'leader_eyebrow', 'label' => 'Leadership eyebrow', 'type' => 'text', 'group' => 'Leadership spotlight', 'value' => 'FOUNDER & MANAGING DIRECTOR'],
                    ['key' => 'member_1_image', 'label' => 'Dr. Kelechi Obi — photo', 'type' => 'image', 'group' => 'Team photos', 'value' => 'images/site/team/kelechi-obi.png'],
                    ['key' => 'member_2_image', 'label' => 'Dr. Reuben Okwunjo — photo', 'type' => 'image', 'group' => 'Team photos', 'value' => 'images/site/team/reuben-okwunjo.png'],
                    ['key' => 'member_3_image', 'label' => 'Emmanuel Samuel Tunde — photo', 'type' => 'image', 'group' => 'Team photos', 'value' => 'images/site/team/emmanuel-tunde.png'],
                    ['key' => 'member_4_image', 'label' => 'Ms. Taslimah Adebimpe Adeogun — photo', 'type' => 'image', 'group' => 'Team photos', 'value' => 'images/site/team/taslimah-adeogun.png'],
                    ['key' => 'leader_quote', 'label' => 'Founder quote', 'type' => 'textarea', 'group' => 'Leadership spotlight', 'value' => 'We are not importing technology for its own sake. Every device we bring in has to change something measurable for a patient — and the facility has to be able to keep using it long after we have gone.'],
                    ['key' => 'team_heading', 'label' => 'Team heading', 'type' => 'text', 'group' => 'Team grid', 'value' => 'Who You Will Work With'],
                    ['key' => 'team_intro', 'label' => 'Team intro', 'type' => 'textarea', 'group' => 'Team grid', 'value' => 'A deliberately small team that owns the pathway end-to-end: clinical assessment, regulatory approval, financial control and partner coordination.'],
                    ['key' => 'ownership_heading', 'label' => 'Ownership heading', 'type' => 'text', 'group' => 'Responsibilities', 'value' => 'Clear Ownership At Every Stage'],
                    ['key' => 'ownership_intro', 'label' => 'Ownership intro', 'type' => 'textarea', 'group' => 'Responsibilities', 'value' => 'Every stage of a deployment has a named owner, so nothing falls between clinical intent and operational delivery.'],
                    ['key' => 'cta_image', 'label' => 'CTA background image', 'type' => 'image', 'group' => 'Call to action', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'cta_eyebrow', 'label' => 'CTA eyebrow', 'type' => 'text', 'group' => 'Call to action', 'value' => 'WORK WITH OUR TEAM'],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'text', 'group' => 'Call to action', 'value' => 'Speak Directly To A Clinician'],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Whether you are a hospital, a manufacturer or a development partner, you will speak with someone who understands both the clinical problem and the procurement reality.'],
                ],
            ],

            'partners' => [
                'title' => 'Partners & Collaboration',
                'meta_title' => 'Partners & Collaboration | Ebukamgor MedTech Ltd',
                'meta_description' => 'Partnership and market entry support for medical device manufacturers, hospitals, universities, investors and development partners entering Nigeria and Africa.',
                'sort' => 7,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/community-outreach.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'PARTNERS & COLLABORATION'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Bringing Healthcare Technology\nInto Africa, Properly"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'We facilitate collaboration between international healthcare technology companies and the Nigerian and African market — with the regulatory, clinical and commercial capability to make a partnership actually work.'],
                    ['key' => 'partners_heading', 'label' => 'Partnership types heading', 'type' => 'text', 'group' => 'Partnership types', 'value' => 'Partnership Types'],
                    ['key' => 'partners_intro', 'label' => 'Partnership types intro', 'type' => 'textarea', 'group' => 'Partnership types', 'value' => 'Five groups we work with to move technology from a decision to a deployed, supported and used system.'],
                    ['key' => 'offer_image', 'label' => 'Offer image', 'type' => 'image', 'group' => 'What we offer', 'value' => 'images/site/community-health.jpg'],
                    ['key' => 'offer_badge_value', 'label' => 'Badge value', 'type' => 'text', 'group' => 'What we offer', 'value' => 'JP'],
                    ['key' => 'offer_badge_label', 'label' => 'Badge label', 'type' => 'text', 'group' => 'What we offer', 'value' => 'Nigeria–Japan Bridge'],
                    ['key' => 'offer_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'group' => 'What we offer', 'value' => 'WHAT WE OFFER PARTNERS'],
                    ['key' => 'offer_title', 'label' => 'Heading', 'type' => 'text', 'group' => 'What we offer', 'value' => 'A Local Partner That Owns The Hard Part'],
                    ['key' => 'offer_text', 'label' => 'Paragraph', 'type' => 'textarea', 'group' => 'What we offer', 'value' => 'Entering an emerging healthcare market is where most technology partnerships stall: regulation, procurement, clinical acceptance, training and after-sales service. We take ownership of that pathway so manufacturers can focus on the product.'],
                    ['key' => 'process_heading', 'label' => 'Process heading', 'type' => 'text', 'group' => 'How partnership works', 'value' => 'From First Contact To Scale'],
                    ['key' => 'process_intro', 'label' => 'Process intro', 'type' => 'textarea', 'group' => 'How partnership works', 'value' => 'A staged approach that lets both sides test fit before committing to volume or exclusivity.'],
                    ['key' => 'international_image', 'label' => 'International collaboration image', 'type' => 'image', 'group' => 'International collaboration', 'value' => 'images/site/doctor-tablet.jpg'],
                    ['key' => 'international_badge_value', 'label' => 'Badge value', 'type' => 'text', 'group' => 'International collaboration', 'value' => 'AF'],
                    ['key' => 'international_badge_label', 'label' => 'Badge label', 'type' => 'text', 'group' => 'International collaboration', 'value' => 'Africa-Wide Ambition'],
                    ['key' => 'international_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'group' => 'International collaboration', 'value' => 'INTERNATIONAL COLLABORATION'],
                    ['key' => 'international_title', 'label' => 'Heading', 'type' => 'text', 'group' => 'International collaboration', 'value' => 'Nigeria–Japan Healthcare Collaboration'],                    ['key' => 'international_text', 'label' => 'Paragraph', 'type' => 'textarea', 'group' => 'International collaboration', 'value' => 'Ebukamgor MedTech Ltd facilitates collaboration between Japanese healthcare technology companies and the Nigerian and wider African healthcare market, through partnerships that support technology transfer, innovation, healthcare infrastructure development and sustainable healthcare investment.'],

                    ['key' => 'cta_image', 'label' => 'CTA background image', 'type' => 'image', 'group' => 'Call to action', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'cta_eyebrow', 'label' => 'CTA eyebrow', 'type' => 'text', 'group' => 'Call to action', 'value' => "LET'S BUILD SOMETHING"],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'text', 'group' => 'Call to action', 'value' => 'Partner With Ebukamgor MedTech'],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Manufacturers, hospitals, universities, investors and development partners — if you are working on healthcare technology access in Africa, we would like to hear from you.'],
                ],
            ],

            'gallery' => [
                'title' => 'Equipment Gallery',
                'meta_title' => 'Medical Equipment Gallery | Ebukamgor MedTech Ltd',
                'meta_description' => 'Browse the medical equipment Ebukamgor MedTech Ltd supplies, installs and supports in Nigeria: patient monitors, ultrasound, neonatal incubators, diagnostic imaging, medical gas and critical care.',
                'sort' => 13,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/equipment/patient-monitor.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'EQUIPMENT GALLERY'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Medical Equipment\nWe Supply & Support"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'Explore the devices and systems we source, install, train and maintain for hospitals, primary health centres and health programmes across Nigeria.'],
                    ['key' => 'gallery_heading', 'label' => 'Gallery heading', 'type' => 'text', 'group' => 'Gallery', 'value' => 'Equipment Currently Available'],
                    ['key' => 'gallery_intro', 'label' => 'Gallery intro', 'type' => 'textarea', 'group' => 'Gallery', 'value' => 'Browse by category, then tell us which equipment your facility is evaluating. We will confirm the specification, regulatory status, lead time and support package before anything is ordered.'],
                    ['key' => 'gallery_note', 'label' => 'Small print under the gallery', 'type' => 'text', 'group' => 'Gallery', 'value' => 'Photographs are representative of the equipment categories we supply. Models, specifications and availability are confirmed per facility.'],
                    ['key' => 'cta_image', 'label' => 'CTA background image', 'type' => 'image', 'group' => 'Call to action', 'value' => 'images/site/equipment/icu-bed.jpg'],
                    ['key' => 'cta_eyebrow', 'label' => 'CTA eyebrow', 'type' => 'text', 'group' => 'Call to action', 'value' => 'REQUEST A DEMONSTRATION'],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'text', 'group' => 'Call to action', 'value' => 'Seen Something Your Facility Needs?'],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Send us the equipment list or the clinical problem you are trying to solve. We will respond with the specification, indicative cost, regulatory requirements and a deployment plan.'],
                ],
            ],

            'blog' => [
                'title' => 'Insights',
                'meta_title' => 'Insights | Ebukamgor MedTech Ltd',
                'meta_description' => 'Articles, deployment notes and clinical technology insights from Ebukamgor MedTech Ltd.',
                'sort' => 8,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/physician-desk.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'CLINICAL TECHNOLOGY INSIGHTS'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Medical Technology,\nDigital Health & Systems Notes"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'Practical writing on medical devices, digital health, maternal and newborn care, and health systems strengthening from Ebukamgor MedTech Ltd.'],
                    ['key' => 'latest_heading', 'label' => 'Latest articles heading', 'type' => 'text', 'group' => 'Articles', 'value' => 'More From Our Team'],
                    ['key' => 'latest_intro', 'label' => 'Latest articles intro', 'type' => 'textarea', 'group' => 'Articles', 'value' => 'Deployment notes, market analysis and clinical perspectives on introducing healthcare technology into African health systems.'],
                    ['key' => 'cta_title', 'label' => 'CTA heading', 'type' => 'text', 'group' => 'Call to action', 'value' => 'Evaluating Healthcare Technology For Your Facility?'],
                    ['key' => 'cta_text', 'label' => 'CTA paragraph', 'type' => 'textarea', 'group' => 'Call to action', 'value' => 'Tell us about your facility, your clinical priorities and your timeline. We will recommend a technology pathway that fits.'],
                ],
            ],

            'contact' => [
                'title' => 'Contact Us',
                'meta_title' => 'Contact Us | Ebukamgor MedTech Ltd',
                'meta_description' => 'Request a demonstration, discuss a deployment or partner with Ebukamgor MedTech Ltd in Abuja, Nigeria.',
                'sort' => 9,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/community-outreach.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'CONTACT US'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'textarea', 'group' => 'Hero', 'value' => "Let's Talk About\nBetter Patient Outcomes"],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'Request a demonstration, discuss a deployment, or explore a partnership. Tell us what you are trying to achieve and we will respond with a practical pathway.'],
                    ['key' => 'form_eyebrow', 'label' => 'Form eyebrow', 'type' => 'text', 'group' => 'Enquiry form', 'value' => 'Request A Demo'],
                    ['key' => 'form_heading', 'label' => 'Form heading', 'type' => 'text', 'group' => 'Enquiry form', 'value' => 'Tell Us About Your Facility'],
                    ['key' => 'form_intro', 'label' => 'Form intro', 'type' => 'textarea', 'group' => 'Enquiry form', 'value' => 'Whether you are equipping a newborn unit, digitising hospital records or introducing a product into the Nigerian market, the more context you give us the more useful our first response will be.'],
                    ['key' => 'map_heading', 'label' => 'Location heading', 'type' => 'text', 'group' => 'Location', 'value' => 'Visit Our Office'],
                    ['key' => 'map_intro', 'label' => 'Location intro', 'type' => 'textarea', 'group' => 'Location', 'value' => 'We welcome hospitals, partners and programme teams to visit us and discuss deployments, training and after-sales support.'],
                ],
            ],

            'privacy' => [
                'title' => 'Privacy Notice',
                'meta_title' => 'Privacy Notice | Ebukamgor',
                'meta_description' => 'How Ebukamgor MedTech Ltd collects, uses and protects personal information.',
                'sort' => 10,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/physician-desk.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'PRIVACY NOTICE'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'text', 'group' => 'Hero', 'value' => 'Privacy Notice'],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'How Ebukamgor MedTech Ltd collects, uses and protects your personal information.'],
                    ['key' => 'legal_date', 'label' => 'Effective date line', 'type' => 'text', 'group' => 'Document', 'value' => 'Effective Date: 11 October 2026 | Last Updated: 11 October 2026'],
                    ['key' => 'legal_body_override', 'label' => 'Replace full legal text (HTML — leave empty to keep the default notice)', 'type' => 'html', 'group' => 'Document', 'value' => ''],
                ],
            ],

            'terms' => [
                'title' => 'Terms & Conditions',
                'meta_title' => 'Terms & Conditions | Ebukamgor',
                'meta_description' => 'Terms and conditions governing use of the Ebukamgor MedTech Ltd website and engagements.',
                'sort' => 11,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/community-health.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'TERMS & CONDITIONS'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'text', 'group' => 'Hero', 'value' => 'Terms & Conditions'],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'The basis on which you may use this website and engage Ebukamgor MedTech Ltd.'],
                    ['key' => 'legal_date', 'label' => 'Effective date line', 'type' => 'text', 'group' => 'Document', 'value' => 'Effective Date: 11 October 2026 | Last Updated: 11 October 2026'],
                    ['key' => 'legal_body_override', 'label' => 'Replace full legal text (HTML — leave empty to keep the default terms)', 'type' => 'html', 'group' => 'Document', 'value' => ''],
                ],
            ],

            'cookies' => [
                'title' => 'Cookie Notice',
                'meta_title' => 'Cookie Notice | Ebukamgor',
                'meta_description' => 'How Ebukamgor MedTech Ltd uses cookies and how you can control them.',
                'sort' => 12,
                'blocks' => [
                    ['key' => 'hero_image', 'label' => 'Hero background image', 'type' => 'image', 'group' => 'Hero', 'value' => 'images/site/digital-health.jpg'],
                    ['key' => 'hero_subtitle', 'label' => 'Hero eyebrow', 'type' => 'text', 'group' => 'Hero', 'value' => 'COOKIE NOTICE'],
                    ['key' => 'hero_title', 'label' => 'Hero heading', 'type' => 'text', 'group' => 'Hero', 'value' => 'Cookie Notice'],
                    ['key' => 'hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'group' => 'Hero', 'value' => 'How we use cookies and similar technologies on our website, and how you can control them.'],
                    ['key' => 'legal_date', 'label' => 'Effective date line', 'type' => 'text', 'group' => 'Document', 'value' => 'Effective Date: 11 October 2026 | Last Updated: 11 October 2026'],
                    ['key' => 'legal_body_override', 'label' => 'Replace full legal text (HTML — leave empty to keep the default notice)', 'type' => 'html', 'group' => 'Document', 'value' => ''],
                ],
            ],
        ];
    }

    public static function page(string $slug): ?array
    {
        return self::pages()[$slug] ?? null;
    }

    public static function value(string $slug, string $key): ?string
    {
        $page = self::page($slug);

        if (! $page) {
            return null;
        }

        foreach ($page['blocks'] as $block) {
            if ($block['key'] === $key) {
                return $block['value'];
            }
        }

        return null;
    }
}
