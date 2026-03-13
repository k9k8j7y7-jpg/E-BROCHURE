# E-Brochure 개발자 문서 (Developer Guide)

이 프로젝트는 프리미엄 디지털 제품 브로슈어를 위한 웹 애플리케이션입니다. 현대적인 UI/UX와 부드러운 인터랙션을 제공하며, 관리자 페이지를 통한 실시간 제품 관리가 가능합니다.

## 🚀 기술 스택 (Tech Stack)

*   **Frontend**: 
    *   [Alpine.js](https://alpinejs.dev/) (경량화된 상태 관리 및 반응형 데이터 바인딩)
    *   [Swiper.js](https://swiperjs.com/) (제품 슬라이더 구현)
    *   [Panzoom](https://github.com/timmywil/panzoom) (이미지 핀치 줌 및 드래그 제어)
    *   [Tailwind CSS v4](https://tailwindcss.com/) (현대적인 유틸리티 퍼스트 스타일링)
    *   [Axios](https://axios-http.com/) (HTTP 통신)
*   **Backend**:
    *   [PHP 8](https://www.php.net/) (RESTful API 기반 데이터 처리)
    *   [MySQL](https://www.mysql.com/) (제품 및 다국어 번역 데이터 관리)
*   **Server**: 
    *   AWS EC2 (Bitnami Apache/PHP/MySQL 환경)

## 🏗️ 프로젝트 구조

```text
E_BROCHURE/
├── admin/               # 관리자 대시보드 (제품 등록, 수정, DB 동기화)
│   ├── index.php        # 관리자 UI (Alpine.js 기반)
│   └── api_mysql.php    # 관리자 전용 API (PHP-PDO)
├── api/                 # 메인 서비스 API
│   └── search.php       # 실시간 제품 검색 엔진 (SQL 기반)
├── assets/              # 미디어 리소스 (이미지, 동영상 등)
├── css/                 # 테마 및 글라스모피즘 스타일링
├── js/
│   └── app.js           # 메인 비즈니스 로직 및 Swiper/Panzoom 제어
├── index.html           # 메인 서비스 랜딩 페이지
└── setup.sql            # 데이터베이스 스키마 정의
```

## 🛠️ 핵심 구현 사항 및 문제 해결 (Key Fixes)

### 1. 이미지 확대 버그 해결 (Panzoom Centering Issue)
상세 보기에서 제품 이미지를 처음 클릭했을 때 이미지가 중앙에 오지 않고 한쪽으로 치우치거나 비정상적으로 크게 나오는 문제를 해결했습니다.

*   **원인**: 
    *   이미지 확대 레이어가 열릴 때 발생하는 Alpine.js의 `x-transition` 애니메이션이 완료되기 전에 Panzoom 라이브러리가 크기를 계산하여 레이아웃 충돌 발생.
*   **해결책 (`js/app.js`)**:
    *   `setTimeout(600ms)`을 사용하여 CSS 트랜지션이 완전히 정착된 후 Panzoom 인스턴스를 초기화하도록 변경.
    *   `initPanzoom` 함수 내에서 `reset({ animate: false })`를 이중으로 호출하여 강제 정중앙 정렬 보장.
    *   `contain: 'inside'` 옵션을 사용하여 이미지가 화면 밖으로 벗어나지 않도록 제어.

### 2. 검색 엔진 최적화
*   `api/search.php`에서 MySQL의 `LIKE` 연산자와 다국어 JSON 컬럼을 활용하여 상품 코드 또는 제품명 기반의 실시간 검색을 지원합니다.

### 3. 화면 우선순위 (Layer Management)
*   모달과 상세 보기 레이어 간의 `z-index` 충돌을 방지하기 위해 전체 화면 뷰어에 `z-[200]`을 할당하여 최상단 노출을 보장했습니다.

## ⚙️ 설치 및 설정 (Installation)

### 1. 데이터베이스 구축
`setup.sql` 파일을 MySQL 서버에서 실행하여 테이블 스키마를 생성합니다.
```bash
mysql -u [USER] -p [DB_NAME] < setup.sql
```

### 2. API 설정
`admin/api_mysql.php` 및 `api/search.php` 파일 상단의 DB 연결 설정을 사용자 환경에 맞게 수정합니다.
```php
$host = '127.0.0.1';
$db   = 'e_brochure';
$user = 'root';
$pass = 'YOUR_PASSWORD';
```

### 3. 로컬 서버 실행
```bash
php -S localhost:8000
```

## ☁️ 배포 가이드 (AWS/Bitnami)

*   **웹 루트**: `/opt/bitnami/apache2/htdocs/`
*   **권한 설정**: 배포 후 파일 수정을 위해 `chown` 및 `chmod` 확인이 필요합니다.
*   **배포 스크립트 예시 (SCP)**:
    ```bash
    scp -i "Key.pem" index.html bitnami@[IP]:/tmp/
    ssh -i "Key.pem" bitnami@[IP] "sudo cp /tmp/index.html /opt/bitnami/apache2/htdocs/"
    ```

---
*Created by Antigravity - Premium Coding Assistant*
