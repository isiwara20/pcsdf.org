<?php
/**
 * Static & Seed Data for PCSDF
 * Contains complete institutional structures, board, patrons, entity partners, and framework systems
 */

$DEFAULT_BOARD = [
    [
        'id' => 1,
        'name' => 'Chaitri (Chai) N. Hapugalle',
        'role' => 'Founder & Board Director',
        'bio' => 'Architect of the PFICF-RSSDF framework. Leading the planetary, intergenerational stewardship agenda linking local communities, human rights, and the global and cosmic commons.',
        'image' => 'assets/images/people/chaitri-hapugalle.jpg',
        'linkedin' => 'https://www.linkedin.com/in/chaitri-hapugalle',
        'website' => 'https://pcsdf.org'
    ],
    [
        'id' => 3,
        'name' => 'Paul Turner',
        'role' => 'Board Member',
        'bio' => 'Senior strategist with The Fund for Peace (FFP). Expert in fragile states indices, peace accords, and systemic human security tracking.',
        'image' => 'assets/images/people/paul-turner.png',
        'linkedin' => 'https://www.linkedin.com/in/paul-turner-ffp',
        'website' => 'https://fundforpeace.org'
    ],
    [
        'id' => 4,
        'name' => 'Saji Prelis',
        'role' => 'Deputy Co-Chair',
        'bio' => 'International leader in youth peacebuilding, violent conflict mitigation, and civic transformation across multilateral frameworks.',
        'image' => 'assets/images/people/saji-prelis.png',
        'linkedin' => 'https://www.linkedin.com/in/sajiprelis',
        'website' => null
    ],
    [
        'id' => 5,
        'name' => 'Christoph Klein',
        'role' => 'Board Member',
        'bio' => 'Managing Partner at ESG Portfolio Management. Pioneer in regenerative finance, green bond verification, and intergenerational capital allocation.',
        'image' => 'assets/images/people/christoph-klein.png',
        'linkedin' => 'https://www.linkedin.com/in/christoph-klein-esg',
        'website' => 'https://esg-pm.com'
    ],
    [
        'id' => 6,
        'name' => 'Thomas Wuchte',
        'role' => 'Board Member',
        'bio' => 'Executive Director of the Center for Multilateral Leadership. Decades of diplomatic leadership in transnational security and multilateral institution-building.',
        'image' => 'assets/images/people/thomas-wuchte.png',
        'linkedin' => 'https://www.linkedin.com/in/thomas-wuchte',
        'website' => null
    ]
];

$DEFAULT_PATRONS = [
    [
        'id' => 13,
        'name' => 'Dr. Nandasiri Jasenthuliyana',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Distinguished authority on international space law and outer space policy; longstanding United Nations leadership on the peaceful uses of outer space.',
        'image' => 'assets/images/people/nandasiri-jasenthuliyana.png',
        'linkedin' => 'https://www.linkedin.com/in/nandasiri-jasentuliyana',
        'is_featured' => false
    ],
    [
        'id' => 1,
        'name' => 'Dr. Otaviano Canuto',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Former Vice President and Executive Director at the World Bank; Senior Fellow at the Policy Center for the New South.',
        'image' => 'assets/images/people/otaviano-canuto.jpg',
        'linkedin' => 'https://www.linkedin.com/in/otaviano-canuto',
        'is_featured' => false
    ],
    [
        'id' => 2,
        'name' => 'Katherine Marshall',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Senior Fellow at Georgetown University’s Berkley Center for Religion, Peace, and World Affairs; leading expert on faith, development, and ethics.',
        'image' => 'assets/images/people/katherine-marshall.png',
        'linkedin' => 'https://www.linkedin.com/in/katherine-marshall-georgetown',
        'is_featured' => false
    ],
    [
        'id' => 3,
        'name' => 'Dr. Frannie Leutier',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'CEO of SouthBridge Investments; former Senior Vice President at African Development Bank and former Vice President at World Bank.',
        'image' => 'assets/images/people/frannie-leutier.png',
        'linkedin' => 'https://www.linkedin.com/in/frannie-leautier',
        'is_featured' => false
    ],
    [
        'id' => 4,
        'name' => 'Dr. Azza Karam',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'President and CEO of Lead Integrity; former Secretary General of Religions for Peace; expert on interfaith multilateralism and gender justice.',
        'image' => 'assets/images/people/azza-karam.png',
        'linkedin' => 'https://www.linkedin.com/in/azza-karam',
        'is_featured' => false
    ],
    [
        'id' => 5,
        'name' => 'Honourable Prasad Kariyawasam',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Former Foreign Secretary of Sri Lanka; former Ambassador to the United States and High Commissioner to India; veteran multilateral diplomat.',
        'image' => 'assets/images/people/prasad-kariyawasam.png',
        'linkedin' => 'https://www.linkedin.com/in/prasad-kariyawasam',
        'is_featured' => false
    ],
    [
        'id' => 6,
        'name' => 'Jean Ayoub',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Recognised for foundational contributions to PCSDF and distinguished international diplomacy. Served 17 years as Secretary-General and CEO of International Social Service (ISS), with global networks across 120+ countries.',
        'image' => 'assets/images/people/jean-ayoub.png',
        'linkedin' => 'https://ch.linkedin.com/in/jeanayoub',
        'is_featured' => true
    ],
    [
        'id' => 7,
        'name' => 'Claire Hutchinson',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Former NATO Secretary General’s Special Representative for Women, Peace and Security; international authority on gender-responsive security.',
        'image' => 'assets/images/people/claire-hutchinson.png',
        'linkedin' => 'https://www.linkedin.com/in/claire-hutchinson-wps',
        'is_featured' => false
    ],
    [
        'id' => 8,
        'name' => 'Professor Milan Kranjc',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Scholar of systemic leadership, crisis dynamics, and organizational psychology; pioneer in organic personal and institutional transformation.',
        'image' => 'assets/images/people/milan-kranjc.png',
        'linkedin' => 'https://www.linkedin.com/in/milankranjc',
        'is_featured' => false
    ],
    [
        'id' => 9,
        'name' => 'Dr. Juha Uitto',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Former Director of the Independent Evaluation Office of the Global Environment Facility (GEF); global authority on environmental evaluation and resilience.',
        'image' => 'assets/images/people/juha-uitto.png',
        'linkedin' => 'https://www.linkedin.com/in/juhauitto',
        'is_featured' => false
    ],
    [
        'id' => 10,
        'name' => 'Lt. General Shokin Chauhan',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Distinguished military commander, former Chairman of the Ceasefire Monitoring Group, and specialist in strategic defense and conflict resolution.',
        'image' => 'assets/images/people/shokin-chauhan.png',
        'linkedin' => 'https://www.linkedin.com/in/lt-general-shokin-chauhan-pvsm-avsm-ysm-sm-vsm-phd-6a1b6964',
        'is_featured' => false
    ],
    [
        'id' => 11,
        'name' => 'Gabe Gabrielle',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Former NASA Engineer, Director, and inspirational global speaker on STEM, planetary stewardship, and science-led future horizons.',
        'image' => 'assets/images/people/gabe-gabrielle.png',
        'linkedin' => 'https://www.linkedin.com/in/gabegabrielle',
        'is_featured' => false
    ],
    [
        'id' => 12,
        'name' => 'Sanjay Rathee',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Founder of Space Development Nexus (SDNx); leader in space sustainability treaties, orbital commons preservation, and Earth-to-orbit governance.',
        'image' => 'assets/images/people/sanjay-rathee.png',
        'linkedin' => 'https://www.linkedin.com/in/sanjay-rathee',
        'is_featured' => false
    ],
    [
        'id' => 13,
        'name' => 'Bruce Knotts',
        'title_role' => 'Patron and Senior Advisor',
        'bio' => 'Chair of the NGO Committee on Disarmament, Peace and Security; former US Diplomat advocating nuclear abolition and UN multilateral cooperation.',
        'image' => 'assets/images/people/bruce-knotts.png',
        'linkedin' => 'https://www.linkedin.com/in/bruce-knotts',
        'is_featured' => false
    ],
];

$DEFAULT_ADVISORS = [
    [
        'id' => 1,
        'name' => 'Dr. Takahisa Karita',
        'title_role' => 'Advisor, Digital Commons & Platform Governance',
        'bio' => 'Co-founder of Unify Platform AG; pioneering decentralized digital architectures and collaborative platforms for multi-stakeholder governance.',
        'image' => 'assets/images/people/takahisa-karita.jpg',
        'linkedin' => 'https://www.linkedin.com/in/takahisa-karita',
        'entity' => 'Unify Platform AG'
    ],
    [
        'id' => 2,
        'name' => 'Johann Hoschtialek',
        'title_role' => 'Advisor, Global Governance Architecture',
        'bio' => 'Leader of 195 in 365; expert in transboundary policy synchronization, intergovernmental convenings, and holistic statecraft.',
        'image' => 'assets/images/partners/195-in-365.png',
        'linkedin' => 'https://www.linkedin.com/in/johann-hoschtialek',
        'entity' => '195 in 365'
    ],
    [
        'id' => 3,
        'name' => 'Dr. Fatemah Khafagy',
        'title_role' => 'Advisor, Gender Justice & Human Rights',
        'bio' => 'Convenor of Arab Civil Society and Feminist Network; pioneer in Arab region women-led peace agreements and social justice movements.',
        'image' => 'assets/images/people/fatemah-khafagy.png',
        'linkedin' => 'https://www.linkedin.com/in/fatemah-khafagy',
        'entity' => 'Arab Civil Society and Feminist Network'
    ],
    [
        'id' => 4,
        'name' => 'Achaleke Christian Leke',
        'title_role' => 'Advisor, Youth Peacebuilding & CVE',
        'bio' => 'Executive Director of Local Youth Corner Cameroon; international award-winning peacebuilder leading youth violent extremism mitigation.',
        'image' => 'assets/images/partners/local-youth-corner.png',
        'linkedin' => 'https://www.linkedin.com/in/achaleke-christian-leke',
        'entity' => 'Local Youth Corner, Cameroon'
    ],
    [
        'id' => 5,
        'name' => 'Vigil Kanethra',
        'title_role' => 'Advisor, Indigenous Wisdom & Ocean Architecture',
        'bio' => 'Royal Chera Dynasty custodian and founder of Vigil Floating City; linking ancient maritime heritage to floating regenerative settlements.',
        'image' => 'assets/images/people/vigil-kanethra.png',
        'linkedin' => 'https://www.linkedin.com/in/vigil-kanethra',
        'entity' => 'Vigil Floating City'
    ],
    [
        'id' => 6,
        'name' => 'Adriaan Kamp',
        'title_role' => 'Advisor, Energy Geopolitics & Transition',
        'bio' => 'Founder of Energy for One World; international energy strategist addressing energy security, affordability, and ecological balance.',
        'image' => 'assets/images/people/adriaan-kamp.png',
        'linkedin' => 'https://www.linkedin.com/in/adriaan-kamp',
        'entity' => 'Energy for One World'
    ],
    [
        'id' => 7,
        'name' => 'Professor Robinah Nanyunja',
        'title_role' => 'Advisor, African Ecological Policy & Enterprise',
        'bio' => 'President of Pilot International; champion of Pan-African sustainable development, ecological forestry, and women-led circular enterprise.',
        'image' => 'assets/images/people/robinah-nanyunja.png',
        'linkedin' => 'https://www.linkedin.com/in/robinah-nanyunja',
        'entity' => 'Pilot International'
    ],
    [
        'id' => 8,
        'name' => 'Gihan Atapattu',
        'title_role' => 'Advisor, Climate Tech & Circular Economy',
        'bio' => 'Founder of PLANet-ZERO; global growth leader advancing climate action by turning waste and emissions into profit, better products, and shared value across supply chains.',
        'image' => 'assets/images/people/gihan-atapattu.jpg',
        'linkedin' => 'https://www.linkedin.com/in/gihan-atapattu-9095a04',
        'entity' => 'PLANet-ZERO'
    ],
    [
        'id' => 9,
        'name' => 'Alain D\'Hoore',
        'title_role' => 'Advisor, Strategic Growth & Partnerships',
        'bio' => 'Business director and commercial growth advisor connecting strategy, people, and partnerships to accelerate sustainable enterprise value.',
        'image' => 'assets/images/people/alain-dhoore.png',
        'linkedin' => 'https://www.linkedin.com/in/alain-dhoe',
        'entity' => null
    ],
    [
        'id' => 10,
        'name' => 'Rukshan Perera',
        'title_role' => 'Advisor, Culture, Arts & Global Diaspora Engagement',
        'bio' => 'International composer, performer, and cultural ambassador connecting music, creativity, and diaspora networks to peace, unity, and sustainable development.',
        'image' => 'assets/images/people/rukshan-perera.png',
        'linkedin' => 'https://www.linkedin.com/in/rukshan-perera-b2963172',
        'entity' => null
    ],
    [
        'id' => 11,
        'name' => 'Jehan Perinpanayagam',
        'title_role' => 'Advisor, Digital Services & Enterprise Transformation',
        'bio' => 'CEO of Infomate (John Keells Holdings); past Chairman of SLASSCOM; leader in outsourcing excellence, innovation, and Sri Lanka\'s ICT/BPM sector.',
        'image' => 'assets/images/people/jehan-peripanayagam.png',
        'linkedin' => 'https://www.linkedin.com/in/jehan-perinpanayagam-9ab21b50',
        'entity' => 'Infomate'
    ],
    [
        'id' => 12,
        'name' => 'Pradeep Sapkota',
        'title_role' => 'Advisor, Science, Technology & Research',
        'bio' => 'Focal point for SUNWay Research and Innovation Center; advancing applied climate research, clean technologies, and circular economy implementation.',
        'image' => 'assets/images/people/pradeep-sapkota.png',
        'linkedin' => 'https://www.linkedin.com/in/pradeep-sapkota',
        'entity' => 'SUNWay Research and Innovation Center'
    ],
    [
        'id' => 13,
        'name' => 'Bhuvan Bhatnagar',
        'title_role' => 'Advisor, Sustainable Development & Humanitarian Cooperation',
        'bio' => 'Advisor supporting peace-led sustainable development, humanitarian cooperation, and SDG-aligned institutional partnerships.',
        'image' => 'assets/images/people/bhuvan-bhatnagar.png',
        'linkedin' => 'https://www.linkedin.com/in/bhuvan-bhatnagar',
        'entity' => null
    ]
];

$DEFAULT_ENTITY_PARTNERS = [
    [
        'id' => 1,
        'name' => 'Unify Platform AG',
        'focal_point' => 'Dr. Takahisa Karita',
        'focal_image' => 'assets/images/people/takahisa-karita.jpg',
        'category' => 'Technology & Platform Systems',
        'logo' => 'assets/images/partners/unify-platform.png',
        'linkedin' => 'https://www.linkedin.com/in/takahisa-karita',
        'description' => 'Decentralized platforms empowering ethical digital commons, knowledge exchange, and multi-stakeholder governance.'
    ],
    [
        'id' => 2,
        'name' => 'The Fund for Peace (FFP)',
        'focal_point' => 'Paul Turner',
        'focal_image' => 'assets/images/people/paul-turner.png',
        'category' => 'Peace & Security Analytics',
        'logo' => 'assets/images/partners/IMG_0805.jpeg',
        'linkedin' => 'https://www.linkedin.com/in/paul-turner-ffp',
        'description' => 'Leading non-profit dedicated to preventing violent conflict and promoting sustainable security; publishers of the Fragile States Index.'
    ],
    [
        'id' => 3,
        'name' => 'NGO Committee for Disarmament, Peace and Security',
        'focal_point' => 'Bruce Knotts',
        'category' => 'Disarmament & Multilateral Action',
        'logo' => 'assets/images/partners/IMG_0612.png',
        'linkedin' => 'https://www.linkedin.com/in/bruce-knotts',
        'description' => 'Consultative body working within the UN system to advocate for arms control, nuclear abolition, and peace education.'
    ],
    [
        'id' => 4,
        'name' => '195 in 365',
        'focal_point' => 'Johann Hoschtialek',
        'category' => 'Global Governance & Multilateralism',
        'logo' => 'assets/images/partners/195-in-365.png',
        'linkedin' => 'https://www.linkedin.com/in/johann-hoschtialek',
        'description' => 'Innovative international initiative connecting 195 sovereign nations across 365 days of collaborative global action.'
    ],
    [
        'id' => 5,
        'name' => 'ESG Portfolio Management',
        'focal_point' => 'Christoph Klein',
        'category' => 'Regenerative Finance & Asset Stewardship',
        'logo' => 'assets/images/partners/esg-portfolio-management.png',
        'linkedin' => 'https://www.linkedin.com/in/christoph-klein-esg',
        'description' => 'European boutique asset manager strictly aligning portfolios with planetary boundaries, SDG impact, and climate transition.'
    ],
    [
        'id' => 6,
        'name' => 'Arab Civil Society and Feminist Network',
        'focal_point' => 'Fatemah Khafagy',
        'focal_image' => 'assets/images/people/fatemah-khafagy.png',
        'category' => 'Civil Society & Feminist Leadership',
        'logo' => 'assets/images/partners/arab-feminist-network.png',
        'linkedin' => 'https://www.linkedin.com/in/fatemah-khafagy',
        'description' => 'Coalition of grassroots Arab civil society bodies promoting human rights, gender equality, and sustainable community empowerment.'
    ],
    [
        'id' => 7,
        'name' => 'Center for Multilateral Leadership',
        'focal_point' => 'Thomas Wuchte',
        'focal_image' => 'assets/images/people/thomas-wuchte.png',
        'category' => 'Diplomacy & Multilateral Capacity',
        'logo' => 'assets/images/partners/center-multilateral-leadership.png',
        'linkedin' => 'https://www.linkedin.com/in/thomas-wuchte',
        'description' => 'Promoting diplomatic leadership, conflict mediation capacity, and multilateral policy convergence in contested regions.'
    ],
    [
        'id' => 8,
        'name' => 'Local Youth Corner, Cameroon',
        'focal_point' => 'Achaleke Christian Leke',
        'category' => 'Youth Peacebuilding & Prevention',
        'logo' => 'assets/images/partners/local-youth-corner.png',
        'linkedin' => 'https://www.linkedin.com/in/achaleke-christian-leke',
        'description' => 'National youth-led NGO building resilience against violent extremism and fostering sustainable livelihoods in Central Africa.'
    ],
    [
        'id' => 9,
        'name' => 'Women Are Change Agents',
        'focal_point' => 'Fatemah Khafagy',
        'focal_image' => 'assets/images/people/fatemah-khafagy.png',
        'category' => 'Women Empowerment & Action',
        'logo' => 'assets/images/partners/IMG_0636.png',
        'linkedin' => 'https://www.linkedin.com/in/fatemah-khafagy',
        'description' => 'Movement mobilizing women as active architects of community resilience, peace accords, and ecological defense.'
    ],
    [
        'id' => 10,
        'name' => 'All India Sustainable Development Council',
        'focal_point' => 'Lt. General Shokin Chauhan; Vigil Kanethra',
        'category' => 'Strategic Development & Security',
        'logo' => 'assets/images/partners/aisdc.png',
        'linkedin' => 'https://www.linkedin.com/in/lt-general-shokin-chauhan-pvsm-avsm-ysm-sm-vsm-phd-6a1b6964',
        'description' => 'Apex national dialogue body connecting military veterans, scientists, and policy experts on sustainable development and resilience.'
    ],
    [
        'id' => 11,
        'name' => 'Global Sustainable Development Council',
        'focal_point' => 'Lt. General Shokin Chauhan; Vigil Kanethra',
        'category' => 'Transnational Governance',
        'logo' => 'assets/images/partners/global-sustainable-council.png',
        'linkedin' => 'https://www.linkedin.com/in/vigil-kanethra',
        'description' => 'International body advocating cross-border ecological corridors, transboundary water treaties, and regenerative cooperation.'
    ],
    [
        'id' => 12,
        'name' => 'Energy for One World',
        'focal_point' => 'Adriaan Kamp',
        'focal_image' => 'assets/images/people/adriaan-kamp.png',
        'category' => 'Energy Transition & Geopolitics',
        'logo' => 'assets/images/partners/energy-for-one-world.png',
        'linkedin' => 'https://www.linkedin.com/in/adriaan-kamp',
        'description' => 'Global energy governance think tank addressing energy security, equity, and environmental regeneration simultaneously.'
    ],
    [
        'id' => 13,
        'name' => 'Royal Chera Dynasty and Family',
        'focal_point' => 'Vigil Kanethra',
        'focal_image' => 'assets/images/people/vigil-kanethra.png',
        'category' => 'Indigenous Wisdom & Ancient Heritage',
        'logo' => 'assets/images/partners/royal-chera.png',
        'linkedin' => 'https://www.linkedin.com/in/vigil-kanethra',
        'description' => 'Custodian of millennia-old maritime wisdom, traditional forestry ethics, and indigenous restorative practices.'
    ],
    [
        'id' => 14,
        'name' => 'SUNWay Research and Innovation Center',
        'focal_point' => 'Pradeep Sapkota',
        'focal_image' => 'assets/images/people/pradeep-sapkota.png',
        'category' => 'Science, Technology & Research',
        'logo' => 'assets/images/partners/IMG_1774.png',
        'linkedin' => 'https://www.linkedin.com/in/pradeep-sapkota',
        'description' => 'Leading innovation hub dedicated to applied climate research, clean technologies, and circular economy implementation.'
    ],
    [
        'id' => 15,
        'name' => 'Space Development Nexus (SDNx)',
        'focal_point' => 'Sanjay Rathee',
        'category' => 'Cosmic Commons & Orbital Governance',
        'logo' => 'assets/images/partners/IMG_0616.jpeg',
        'linkedin' => 'https://www.linkedin.com/in/sanjay-rathee',
        'description' => 'International consortium stewarding outer space sustainability, orbital debris mitigation, and celestial environmental law.'
    ],
    [
        'id' => 16,
        'name' => 'Pilot International',
        'focal_point' => 'Professor Robinah Nanyunja',
        'focal_image' => 'assets/images/people/robinah-nanyunja.png',
        'category' => 'Environmental Policy & African Ecology',
        'logo' => 'assets/images/partners/pilot-international.png',
        'linkedin' => 'https://www.linkedin.com/in/robinah-nanyunja',
        'description' => 'Pan-African environmental organization championing sustainable forestry, ecological stewardship, and international climate governance.'
    ],
    [
        'id' => 17,
        'name' => 'Women Entrepreneurship Forum Africa',
        'focal_point' => 'Professor Robinah Nanyunja',
        'focal_image' => 'assets/images/people/robinah-nanyunja.png',
        'category' => 'Enterprise & Gender Equity',
        'logo' => 'assets/images/partners/wefa.png',
        'linkedin' => 'https://www.linkedin.com/in/robinah-nanyunja',
        'description' => 'Empowering women-led enterprises to scale sustainable agribusiness, renewable energy solutions, and equitable supply chains.'
    ],
    [
        'id' => 18,
        'name' => 'Youth Entrepreneurship Forum Africa',
        'focal_point' => 'Professor Robinah Nanyunja',
        'focal_image' => 'assets/images/people/robinah-nanyunja.png',
        'category' => 'Youth Innovation & Green Jobs',
        'logo' => 'assets/images/partners/yefa.png',
        'linkedin' => 'https://www.linkedin.com/in/robinah-nanyunja',
        'description' => 'Equipping young African leaders with regenerative business skills, tech innovation labs, and circular entrepreneurship seed funding.'
    ],
    [
        'id' => 19,
        'name' => 'Munir Mezyed Foundation',
        'focal_point' => 'Munir Mezyed',
        'category' => 'Arts, Poetry & Human Culture',
        'logo' => 'assets/images/partners/munir-mezyed-foundation.png',
        'linkedin' => null,
        'description' => 'Fostering world peace, cultural empathy, and intercultural dialogue through poetry, translation, and literary diplomacy.'
    ],
    [
        'id' => 20,
        'name' => 'Vigil Floating City',
        'focal_point' => 'Vigil Kanethra',
        'focal_image' => 'assets/images/people/vigil-kanethra.png',
        'category' => 'Regenerative Ocean Architecture',
        'logo' => 'assets/images/partners/vigil-floating-city.png',
        'linkedin' => 'https://www.linkedin.com/in/vigil-kanethra',
        'description' => 'Pioneering floating amphibious resilient settlements, ocean energy harvesting, and coastal climate adaptation.'
    ],
    [
        'id' => 21,
        'name' => 'Vigil Cruisevoy Limited',
        'focal_point' => 'Vigil Kanethra',
        'focal_image' => 'assets/images/people/vigil-kanethra.png',
        'category' => 'Green Maritime & Blue Economy',
        'logo' => 'assets/images/partners/vigil-cruisevoy.png',
        'linkedin' => 'https://www.linkedin.com/in/vigil-kanethra',
        'description' => 'Transformative eco-maritime transport systems aligning marine logistics with zero emissions and biodiversity protection.'
    ],
    [
        'id' => 22,
        'name' => 'World Peace Board',
        'focal_point' => 'Lt. General Shokin Chauhan; Vigil Kanethra',
        'category' => 'Global Peace Architecture',
        'logo' => 'assets/images/partners/IMG_0634.png',
        'linkedin' => 'https://www.linkedin.com/in/lt-general-shokin-chauhan-pvsm-avsm-ysm-sm-vsm-phd-6a1b6964',
        'description' => 'International initiative uniting defense leaders, peace researchers, and diplomats to advance peaceful resolution of systemic conflicts.'
    ],
    [
        'id' => 23,
        'name' => 'Odyssey International Festival',
        'focal_point' => 'Munir Mezyed',
        'category' => 'Arts, Culture & Peace Diplomacy',
        'logo' => 'assets/images/partners/odyssey-international-festival.png',
        'linkedin' => null,
        'description' => 'International cultural festival advancing peace, dialogue, and shared humanity through arts and intercultural exchange.'
    ]
];

$DEFAULT_ACCORDS = [
    [
        'title' => 'San Francisco Peace Treaty (1951)',
        'year' => '1951',
        'summary' => 'Formally concluded WWII between the Allied Powers and Japan. J.R. Jayawardene delivered an unforgettable plea for magnanimity, quoting the Buddha: "Hatred ceases not by hatred, but by love" — securing Japan’s rehabilitation into the family of nations.',
        'key_figure' => 'J. R. Jayawardene (Sri Lanka)',
        'link' => 'https://island.lk/jrjs-san-francisco-speech-that-won-japans-eternal-gratitude/'
    ],
    [
        'title' => 'Paris Peace Accords (1973)',
        'year' => '1973',
        'summary' => 'Ended direct U.S. combat involvement in Vietnam, demonstrating how sustained diplomatic negotiation can de-escalate protracted ideological warfare.',
        'key_figure' => 'Henry Kissinger & Le Duc Tho',
        'link' => 'https://www.ebsco.com/research-starters/history/analysis-paris-peace-accords'
    ],
    [
        'title' => 'Camp David Accords (1978)',
        'year' => '1978',
        'summary' => 'Landmark summit resulting in the first peace treaty between Israel and an Arab nation (Egypt), demonstrating the transformative power of third-party mediation.',
        'key_figure' => 'Anwar Sadat, Menachem Begin, Jimmy Carter',
        'link' => 'https://history.state.gov/milestones/1977-1980/camp-david'
    ],
    [
        'title' => 'Indo-Lanka Peace Accord (1987)',
        'year' => '1987',
        'summary' => 'Bilateral accord between India and Sri Lanka aimed at resolving ethnic civil strife, creating provincial devolution councils and establishing peacekeeping operations.',
        'key_figure' => 'Rajiv Gandhi & J. R. Jayawardene',
        'link' => '#'
    ],
    [
        'title' => 'Oslo Accords (1993)',
        'year' => '1993',
        'summary' => 'Historic breakthrough establishing direct negotiations and mutual recognition between Israel and the Palestine Liberation Organization (PLO) for Palestinian self-governance.',
        'key_figure' => 'Yitzhak Rabin & Yasser Arafat',
        'link' => 'https://history.state.gov/milestones/1993-2000/oslo'
    ],
    [
        'title' => 'Colombian Peace Agreement (2016)',
        'year' => '2016',
        'summary' => 'Exemplary negotiated accord ending 50+ years of armed conflict between the State of Colombia and the FARC-EP guerilla movement, featuring truth and reconciliation tribunals.',
        'key_figure' => 'Juan Manuel Santos',
        'link' => 'https://www.eeas.europa.eu/eeas/historical-peace-agreement-colombia_und_en'
    ],
    [
        'title' => 'Abraham Accords (2020)',
        'year' => '2020',
        'summary' => 'Series of normalization treaties between Israel and regional Arab partners including the UAE, Bahrain, Sudan, and Morocco, opening new channels for economic and technological exchange.',
        'key_figure' => 'Regional Diplomatic Envoys',
        'link' => 'https://2017-2021.state.gov/the-abraham-accords/'
    ]
];

$NINE_PILLARS = [
    [
        'name' => 'Retention',
        'icon' => 'shield-check',
        'summary' => 'Halting further degradation by preserving existing pristine biomes, carbon sinks, and indigenous ancestral lands before loss occurs.'
    ],
    [
        'name' => 'Conservation',
        'icon' => 'leaf',
        'summary' => 'Systematic scientific and cultural stewardship of vulnerable wildlife, biodiversity corridors, water basins, and seed heritage.'
    ],
    [
        'name' => 'Restoration',
        'icon' => 'arrow-path',
        'summary' => 'Active rehabilitation of degraded lands, rewilding landscapes, cleansing polluted waterways, and rebuilding damaged ecological balances.'
    ],
    [
        'name' => 'Regeneration',
        'icon' => 'sparkles',
        'summary' => 'Designing human and ecological systems to continuously self-renew, produce net-positive life outcomes, and enrich fertility across generations.'
    ],
    [
        'name' => 'Circularity',
        'icon' => 'arrow-repeat',
        'summary' => 'Eliminating waste and toxic discharge through cradle-to-cradle closed-loop material cycles, remanufacturing, and bio-compatible materials.'
    ],
    [
        'name' => 'Mitigation',
        'icon' => 'speedometer2',
        'summary' => 'Rapid, aggressive decarbonization of power, industry, transport, and agriculture to stay well within planetary tipping-point thresholds.'
    ],
    [
        'name' => 'Adaptation',
        'icon' => 'shield-shaded',
        'summary' => 'Building deep socio-ecological resilience and climate-proof infrastructure for vulnerable communities facing extreme climate disruptions.'
    ],
    [
        'name' => 'Transformation',
        'icon' => 'lightning-charge',
        'summary' => 'Fundamental structural restructuring of legal, economic, educational, and governance institutions away from extraction toward stewardship.'
    ],
    [
        'name' => 'Climate Justice',
        'icon' => 'balance-scale',
        'summary' => 'Upholding intergenerational equity, honoring indigenous sovereignty, and guaranteeing reparative financing for the Global South and the vulnerable.'
    ]
];
