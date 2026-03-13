CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL,
    image VARCHAR(255),
    themeColor VARCHAR(20),
    videoUrl VARCHAR(255),
    translations JSON
);

TRUNCATE TABLE products;

INSERT INTO products (code, image, themeColor, videoUrl, translations) VALUES 
('PHN-X1-BLK', 'assets/images/s1.png', '#121212', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '{
    "ko": {"title": "실크 블랙 스마트폰 X1", "description": "초슬림 베젤과 강력한 성능을 결합한 차세대 스마트폰.", "price": "₩1,250,000", "specs": "화면: 6.8인치 OLED\\nCPU: Octa-core 3.2GHz\\n배터리: 5000mAh"},
    "en": {"title": "Silk Black Smartphone X1", "description": "Next-gen smartphone combining ultra-slim bezels with powerful performance.", "price": "$999", "specs": "Display: 6.8 inch OLED\\nCPU: Octa-core 3.2GHz\\nBattery: 5000mAh"},
    "zh": {"title": "丝绸黑智能手机 X1", "description": "结合超窄边框与强劲性能的次世代智能手机。", "price": "¥7,200", "specs": "屏幕：6.8英寸 OLED\\nCPU：八核 3.2GHz\\n电池：5000mAh"}
}'),
('AUD-AIR-SVR', 'assets/images/s2.png', '#e0e0e0', '', '{
    "ko": {"title": "실버 에어 이어버즈", "description": "고해상도 오디오와 능동형 소음 제거 기능을 갖춘 프리미엄 이어폰.", "price": "₩298,000", "specs": "오디오: Hi-Res Wireless\\nANC: 45dB\\n재생시간: 30시간"},
    "en": {"title": "Silver Air Earbuds", "description": "Premium earphones with high-resolution audio and active noise cancellation.", "price": "$220", "specs": "Audio: Hi-Res Wireless\\nANC: 45dB\\nPlaytime: 30 hours"},
    "zh": {"title": "银色空气耳塞", "description": "具备高分辨率音频和主动降噪功能的顶级耳机。", "price": "¥1,580", "specs": "音频：Hi-Res Wireless\\nANC：45dB\\n播放时间：30小时"}
}'),
('LMP-GLS-GLW', 'assets/images/s3.png', '#fff8e1', '', '{
    "ko": {"title": "프로스티드 글라스 램프", "description": "스마트 홈 연동이 가능한 미니멀한 디자인의 무드 조명.", "price": "₩155,000", "specs": "밝기: 800 루멘\\n연결: Wi-Fi, Bluetooth\\n색상: RGB 1600만색"},
    "en": {"title": "Frosted Glass Smart Lamp", "description": "Minimalist mood lighting with smart home integration.", "price": "$125", "specs": "Brightness: 800 Lumens\\nConnectivity: Wi-Fi, Bluetooth\\nColors: 16M RGB"},
    "zh": {"title": "磨砂玻璃智能灯", "description": "支持智能家居联动的极简设计氛围灯。", "price": "¥899", "specs": "亮度：800流明\\n连接：Wi-Fi, 蓝牙\\n颜色：1600万色 RGB"}
}'),
('CHR-VEL-GRN', 'assets/images/s4.png', '#2e4d3a', '', '{
    "ko": {"title": "에메랄드 벨벳 라운지 체어", "description": "최상의 안락함을 제공하는 럭셔리 디자인 가구.", "price": "₩890,000", "specs": "소재: 이탈리안 벨벳, 골드 메탈\\n사이즈: 75x85x95 cm\\n제조국: 이탈리아"},
    "en": {"title": "Emerald Velvet Lounge Chair", "description": "Luxury design furniture providing ultimate comfort.", "price": "$720", "specs": "Material: Italian Velvet, Gold Metal\\nSize: 75x85x95 cm\\nOrigin: Italy"},
    "zh": {"title": "翡翠绿天鹅绒休闲椅", "description": "提供极致舒适感的奢侈设计家具。", "price": "¥5,200", "specs": "材质：意大利天鹅绒，金色金属\\n尺寸：75x85x95 cm\\n产地：意大利"}
}'),
('PRM-GOLD-50', 'assets/images/s5.png', '#d4af37', '', '{
    "ko": {"title": "골드 오라 퍼퓸", "description": "깊고 매혹적인 향의 프리미엄 니치 향수.", "price": "₩210,000", "specs": "용량: 50ml\\n노트: 우디, 앰버, 머스크\\n타입: 오 드 퍼퓸"},
    "en": {"title": "Gold Aura Perfume", "description": "Premium niche perfume with a deep and captivating scent.", "price": "$165", "specs": "Volume: 50ml\\nNotes: Woody, Amber, Musk\\nType: Eau de Parfum"},
    "zh": {"title": "金色光环香水", "description": "深沉迷人香气的顶级小众香水。", "price": "¥1,480", "specs": "容量：50ml\\n香调：木质，琥珀，麝香\\n类型：浓香水 (EDP)"}
}'),
('CAM-MIR-BLK', 'assets/images/s6.png', '#212121', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '{
    "ko": {"title": "프로 블랙 미러리스 카메라", "description": "전문가급 영상 촬영과 사진을 위한 하이엔드 카메라.", "price": "₩3,450,000", "specs": "센서: 풀프레임 CMOS\\n해상도: 4500만 화소\\n영상: 8K 30p"},
    "en": {"title": "Pro Black Mirrorless Camera", "description": "High-end camera for professional-grade video and photography.", "price": "$2,600", "specs": "Sensor: Full-frame CMOS\\nResolution: 45MP\\nVideo: 8K 30p"},
    "zh": {"title": "黑色专业微单相机", "description": "为专业级视频和摄影打造的顶级相机。", "price": "¥18,500", "specs": "传感器：全画幅 CMOS\\n像素：4500万\\n视频：8K 30p"}
}'),
('KBD-RGB-MCH', 'assets/images/s7.png', '#37474f', '', '{
    "ko": {"title": "커스텀 기계식 키보드", "description": "최상의 타건감과 화려한 RGB 조명의 기계식 키보드.", "price": "₩325,000", "specs": "축: 게이트론 황축\\n레이아웃: 75% 콤팩트\\n연결: 유무선 겸용"},
    "en": {"title": "Custom Mechanical Keyboard", "description": "Mechanical keyboard with ultimate typing feel and brilliant RGB.", "price": "$245", "specs": "Switch: Gateron Yellow\\nLayout: 75% Compact\\nConnectivity: Wired/Wireless"},
    "zh": {"title": "定制机械键盘", "description": "具备极致手感和华丽 RGB 灯光的机械键盘。", "price": "¥1,780", "specs": "轴体：佳达隆黄轴\\n布局：75% 紧凑型\\n连接：有线/无线双模"}
}'),
('WLT-NAVY-LTR', 'assets/images/s8.png', '#1a237e', '', '{
    "ko": {"title": "네이비 프리미엄 가죽 지갑", "description": "장인의 손길로 완성된 최상급 가죽 지갑.", "price": "₩480,000", "specs": "소재: 고트 스킨\\n수납: 카드 8슬롯, 지폐 2칸\\n특징: RFID 차단"},
    "en": {"title": "Navy Premium Leather Wallet", "description": "Top-tier leather wallet handcrafted by artisans.", "price": "$385", "specs": "Material: Goat Skin\\nStorage: 8 Card Slots, 2 Bills\\nFeature: RFID Blocking"},
    "zh": {"title": "海军蓝顶级皮革钱包", "description": "匠心打造的顶级皮革钱包。", "price": "¥2,750", "specs": "材质：山羊皮\\n收纳：8个卡位，2个钞票位\\n特点：RFID 阻断防护"}
}'),
('SKN-ROSE-SET', 'assets/images/s9.png', '#fce4ec', '', '{
    "ko": {"title": "어드밴스드 로즈 스킨케어 세트", "description": "피부 재생과 미백을 돕는 로즈 에센셜 스킨케어.", "price": "₩265,000", "specs": "구성: 에센스, 크림, 토너\\n성분: 다마스크 장미수\\n용량: 각 120ml"},
    "en": {"title": "Advanced Rose Skincare Set", "description": "Rose essential skincare for skin regeneration and whitening.", "price": "$210", "specs": "Includes: Essence, Cream, Toner\\nMain: Damask Rose Water\\nVolume: 120ml each"},
    "zh": {"title": "高级玫瑰护肤套装", "description": "助力肌肤再生与美白的玫瑰精华护肤。 ", "price": "¥1,520", "specs": "构成：精华，面霜，柔肤水\\n成分：大马士革玫瑰水\\n容量：各120ml"}
}'),
('CFF-EXP-AUTO', 'assets/images/s10.png', '#4e342e', '', '{
    "ko": {"title": "전자동 에스프레소 머신", "description": "터치 한 번으로 즐기는 완벽한 정통 에스프레소.", "price": "₩1,450,000", "specs": "압력: 19 바\\n기능: 원두 분쇄, 밀크 스팀\\n컨트롤: 풀 컬러 터치 스크린"},
    "en": {"title": "Auto Espresso Machine", "description": "Perfect authentic espresso with just one touch.", "price": "$1,150", "specs": "Pressure: 19 Bar\\nFeatures: Bean Grinder, Milk Steam\\nControl: Full Color Touch"},
    "zh": {"title": "全自动意式咖啡机", "description": "只需轻轻一按即可享受完美的正统意式浓缩咖啡。", "price": "¥8,300", "specs": "压力：19 Bar\\n功能：磨豆，奶泡蒸汽\\n控制：全彩触摸屏"}
}');
