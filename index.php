<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameQXHub - Professional Exterior Design Solutions</title>
    <meta name="description" content="GameQXHub specializes in innovative exterior design solutions for residential and commercial properties. Our expert team transforms outdoor spaces with creative landscaping, architectural enhancements, and sustainable design practices. Click here to continue exploring our comprehensive services.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .gqx-header-container-9x4 {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .gqx-nav-wrapper-7k2 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .gqx-logo-text-5m8 {
            font-size: 2rem;
            font-weight: bold;
            color: #3498db;
        }

        .gqx-nav-menu-3p1 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .gqx-nav-item-8r6 a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        .gqx-nav-item-8r6 a:hover {
            background-color: #3498db;
            color: white;
        }

        .gqx-main-content-4t9 {
            margin-top: 80px;
        }

        .gqx-hero-section-2w7 {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');
            background-size: cover;
            background-position: center;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .gqx-hero-content-6n3 {
            max-width: 800px;
            padding: 2rem;
        }

        .gqx-hero-title-1q5 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .gqx-hero-subtitle-9z8 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .gqx-cta-button-7x4 {
            background-color: #e74c3c;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin: 0.5rem;
        }

        .gqx-cta-button-7x4:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .gqx-section-wrapper-5k9 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .gqx-services-grid-3m7 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .gqx-service-card-8p2 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            border-left: 5px solid #3498db;
        }

        .gqx-service-card-8p2:hover {
            transform: translateY(-5px);
        }

        .gqx-service-icon-4r1 {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 1rem;
        }

        .gqx-service-title-6w5 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .gqx-about-section-2n8 {
            background: linear-gradient(135deg, #ecf0f1, #bdc3c7);
            padding: 4rem 0;
        }

        .gqx-about-grid-7q3 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .gqx-about-image-9k4 {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .gqx-about-image-9k4 img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .gqx-history-timeline-5x7 {
            background: white;
            padding: 4rem 0;
        }

        .gqx-timeline-item-3z9 {
            display: flex;
            margin-bottom: 3rem;
            position: relative;
        }

        .gqx-timeline-year-8m1 {
            background: #3498db;
            color: white;
            padding: 1rem;
            border-radius: 50%;
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 2rem;
            flex-shrink: 0;
        }

        .gqx-timeline-content-6p4 {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            flex: 1;
            border-left: 4px solid #3498db;
        }

        .gqx-reviews-section-4w8 {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 4rem 0;
        }

        .gqx-reviews-grid-7n2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .gqx-review-card-9q5 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .gqx-review-stars-3k8 {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .gqx-reviewer-name-6t7 {
            font-weight: bold;
            margin-top: 1rem;
            color: #3498db;
        }

        .gqx-footer-container-8z3 {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 1rem;
        }

        .gqx-footer-grid-5r9 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .gqx-footer-section-2m4 h3 {
            color: #3498db;
            margin-bottom: 1rem;
        }

        .gqx-footer-section-2m4 p, .gqx-footer-section-2m4 a {
            color: #ecf0f1;
            text-decoration: none;
            line-height: 1.8;
        }

        .gqx-footer-section-2m4 a:hover {
            color: #3498db;
        }

        .gqx-phone-link-7w1 {
            color: #3498db !important;
            font-weight: bold;
        }

        .gqx-copyright-1x6 {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #34495e;
            margin-top: 2rem;
            color: #95a5a6;
        }

        .gqx-modal-overlay-4p8 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .gqx-modal-content-9k3 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 80%;
            max-height: 80%;
            overflow-y: auto;
            width: 600px;
        }

        .gqx-modal-close-6t2 {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .gqx-section-title-8n7 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
            color: #2c3e50;
            position: relative;
        }

        .gqx-section-title-8n7::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: #3498db;
            border-radius: 2px;
        }

        .gqx-specialty-grid-5m9 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .gqx-specialty-card-7p3 {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .gqx-specialty-card-7p3:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .gqx-specialty-image-2w6 {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .gqx-specialty-content-9r4 {
            padding: 1.5rem;
        }

        .gqx-process-section-3k1 {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 4rem 0;
        }

        .gqx-process-steps-6z8 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .gqx-process-step-4n5 {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            position: relative;
        }

        .gqx-step-number-7q2 {
            background: #3498db;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .gqx-team-section-8x9 {
            background: white;
            padding: 4rem 0;
        }

        .gqx-team-grid-5w3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .gqx-team-card-2p7 {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 15px;
            transition: transform 0.3s;
        }

        .gqx-team-card-2p7:hover {
            transform: translateY(-5px);
        }

        .gqx-team-image-9m4 {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            background-size: cover;
            background-position: center;
            border: 4px solid #3498db;
        }

        @media (max-width: 768px) {
            .gqx-nav-menu-3p1 {
                display: none;
            }
            
            .gqx-hero-title-1q5 {
                font-size: 2.5rem;
            }
            
            .gqx-about-grid-7q3 {
                grid-template-columns: 1fr;
            }
            
            .gqx-timeline-item-3z9 {
                flex-direction: column;
                text-align: center;
            }
            
            .gqx-timeline-year-8m1 {
                margin: 0 auto 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="gqx-header-container-9x4">
        <nav class="gqx-nav-wrapper-7k2">
            <div class="gqx-logo-text-5m8">GameQXHub</div>
            <ul class="gqx-nav-menu-3p1">
                <li class="gqx-nav-item-8r6"><a href="#home">Home</a></li>
                <li class="gqx-nav-item-8r6"><a href="#services">Services</a></li>
                <li class="gqx-nav-item-8r6"><a href="#about">About</a></li>
                <li class="gqx-nav-item-8r6"><a href="#specialties">Specialties</a></li>
                <li class="gqx-nav-item-8r6"><a href="#process">Process</a></li>
                <li class="gqx-nav-item-8r6"><a href="#history">History</a></li>
                <li class="gqx-nav-item-8r6"><a href="#team">Team</a></li>
                <li class="gqx-nav-item-8r6"><a href="#reviews">Reviews</a></li>
                <li class="gqx-nav-item-8r6"><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main class="gqx-main-content-4t9">
        <section id="home" class="gqx-hero-section-2w7">
            <div class="gqx-hero-content-6n3">
                <h1 class="gqx-hero-title-1q5">Transform Your Outdoor Spaces</h1>
                <p class="gqx-hero-subtitle-9z8">Expert exterior design solutions that bring your vision to life with innovative landscaping and architectural enhancements</p>
                <a href="#services" class="gqx-cta-button-7x4">Click Here to Continue</a>
                <a href="#contact" class="gqx-cta-button-7x4">Get Started Today</a>
            </div>
        </section>

        <section id="services" class="gqx-section-wrapper-5k9">
            <h2 class="gqx-section-title-8n7">Our Services</h2>
            <div class="gqx-services-grid-3m7">
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">🏡</div>
                    <h3 class="gqx-service-title-6w5">Residential Landscaping</h3>
                    <p>Complete outdoor transformations for homes including garden design, hardscaping, and sustainable plant selections that enhance curb appeal and property value.</p>
                </div>
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">🏢</div>
                    <h3 class="gqx-service-title-6w5">Commercial Exteriors</h3>
                    <p>Professional exterior design for businesses, office complexes, and retail spaces that create welcoming environments and reflect brand identity.</p>
                </div>
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">🌿</div>
                    <h3 class="gqx-service-title-6w5">Sustainable Solutions</h3>
                    <p>Eco-friendly design approaches using native plants, water-efficient irrigation systems, and environmentally conscious materials for long-term sustainability.</p>
                </div>
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">🎨</div>
                    <h3 class="gqx-service-title-6w5">Architectural Features</h3>
                    <p>Custom outdoor structures, decorative elements, and architectural enhancements that add character and functionality to exterior spaces.</p>
                </div>
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">💧</div>
                    <h3 class="gqx-service-title-6w5">Water Features</h3>
                    <p>Design and installation of fountains, ponds, and water gardens that create tranquil focal points and enhance the natural beauty of outdoor areas.</p>
                </div>
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">🔧</div>
                    <h3 class="gqx-service-title-6w5">Maintenance Programs</h3>
                    <p>Comprehensive maintenance services to keep your exterior spaces looking their best throughout all seasons with regular care and seasonal adjustments.</p>
                </div>
            </div>
        </section>

        <section id="about" class="gqx-about-section-2n8">
            <div class="gqx-section-wrapper-5k9">
                <h2 class="gqx-section-title-8n7">About GameQXHub</h2>
                <div class="gqx-about-grid-7q3">
                    <div class="gqx-about-image-9k4">
                        <img src="https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Professional exterior design team at work">
                    </div>
                    <div>
                        <h3>Creating Exceptional Outdoor Environments</h3>
                        <p>GameQXHub has been at the forefront of exterior design innovation for over two decades. Our team of experienced professionals combines artistic vision with practical expertise to create outdoor spaces that exceed expectations.</p>
                        <p>We believe that every exterior space has unique potential. Our approach involves careful analysis of site conditions, client preferences, and environmental factors to develop customized solutions that stand the test of time.</p>
                        <p>From initial concept to final implementation, we maintain the highest standards of quality and attention to detail. Our commitment to excellence has earned us recognition as a trusted partner for residential and commercial exterior design projects.</p>
                        <a href="#contact" class="gqx-cta-button-7x4">Click Here to Continue</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="specialties" class="gqx-section-wrapper-5k9">
            <h2 class="gqx-section-title-8n7">Our Specialties</h2>
            <div class="gqx-specialty-grid-5m9">
                <div class="gqx-specialty-card-7p3">
                    <div class="gqx-specialty-image-2w6" style="background-image: url('https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=400');"></div>
                    <div class="gqx-specialty-content-9r4">
                        <h3>Modern Garden Design</h3>
                        <p>Contemporary outdoor spaces featuring clean lines, innovative plant combinations, and cutting-edge design elements that reflect current trends while maintaining timeless appeal.</p>
                    </div>
                </div>
                <div class="gqx-specialty-card-7p3">
                    <div class="gqx-specialty-image-2w6" style="background-image: url('https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=400');"></div>
                    <div class="gqx-specialty-content-9r4">
                        <h3>Hardscape Installation</h3>
                        <p>Expert installation of patios, walkways, retaining walls, and other structural elements using quality materials and proven construction techniques for lasting durability.</p>
                    </div>
                </div>
                <div class="gqx-specialty-card-7p3">
                    <div class="gqx-specialty-image-2w6" style="background-image: url('https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=400');"></div>
                    <div class="gqx-specialty-content-9r4">
                        <h3>Lighting Solutions</h3>
                        <p>Comprehensive outdoor lighting design that enhances safety, security, and ambiance while highlighting key architectural and landscape features throughout the evening hours.</p>
                    </div>
                </div>
                <div class="gqx-specialty-card-7p3">
                    <div class="gqx-specialty-image-2w6" style="background-image: url('https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=400');"></div>
                    <div class="gqx-specialty-content-9r4">
                        <h3>Seasonal Planning</h3>
                        <p>Strategic plant selection and design planning that ensures year-round visual interest with seasonal color changes, texture variations, and continuous blooming cycles.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="process" class="gqx-process-section-3k1">
            <div class="gqx-section-wrapper-5k9">
                <h2 class="gqx-section-title-8n7">Our Design Process</h2>
                <div class="gqx-process-steps-6z8">
                    <div class="gqx-process-step-4n5">
                        <div class="gqx-step-number-7q2">1</div>
                        <h3>Initial Consultation</h3>
                        <p>We begin with a comprehensive site visit and consultation to understand your vision, assess existing conditions, and discuss project goals and budget considerations.</p>
                    </div>
                    <div class="gqx-process-step-4n5">
                        <div class="gqx-step-number-7q2">2</div>
                        <h3>Design Development</h3>
                        <p>Our team creates detailed design concepts incorporating your preferences, site requirements, and best practices for sustainable and functional outdoor spaces.</p>
                    </div>
                    <div class="gqx-process-step-4n5">
                        <div class="gqx-step-number-7q2">3</div>
                        <h3>Project Planning</h3>
                        <p>We develop comprehensive project timelines, material specifications, and coordination schedules to ensure smooth execution and minimal disruption to your daily routine.</p>
                    </div>
                    <div class="gqx-process-step-4n5">
                        <div class="gqx-step-number-7q2">4</div>
                        <h3>Implementation</h3>
                        <p>Our skilled craftsmen bring the design to life with careful attention to detail, quality materials, and professional installation techniques that ensure lasting results.</p>
                        <a href="#contact" class="gqx-cta-button-7x4" style="margin-top: 1rem; font-size: 0.9rem; padding: 0.7rem 1.5rem;">Click Here to Continue</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="history" class="gqx-history-timeline-5x7">
            <div class="gqx-section-wrapper-5k9">
                <h2 class="gqx-section-title-8n7">Our Journey</h2>
                <div class="gqx-timeline-item-3z9">
                    <div class="gqx-timeline-year-8m1">2001</div>
                    <div class="gqx-timeline-content-6p4">
                        <h3>Company Foundation</h3>
                        <p>GameQXHub was established with a vision to revolutionize exterior design through innovative approaches and sustainable practices. Our founders brought together decades of combined experience in landscape architecture and environmental design.</p>
                    </div>
                </div>
                <div class="gqx-timeline-item-3z9">
                    <div class="gqx-timeline-year-8m1">2005</div>
                    <div class="gqx-timeline-content-6p4">
                        <h3>Commercial Expansion</h3>
                        <p>We expanded our services to include large-scale commercial projects, working with major corporations and municipalities to create impressive exterior environments that serve both functional and aesthetic purposes.</p>
                    </div>
                </div>
                <div class="gqx-timeline-item-3z9">
                    <div class="gqx-timeline-year-8m1">2010</div>
                    <div class="gqx-timeline-content-6p4">
                        <h3>Sustainability Focus</h3>
                        <p>We pioneered the integration of sustainable design principles, becoming early adopters of water-efficient irrigation systems, native plant landscaping, and environmentally responsible construction practices.</p>
                    </div>
                </div>
                <div class="gqx-timeline-item-3z9">
                    <div class="gqx-timeline-year-8m1">2015</div>
                    <div class="gqx-timeline-content-6p4">
                        <h3>Technology Integration</h3>
                        <p>We embraced cutting-edge design technology, incorporating 3D modeling, drone surveying, and smart irrigation systems to enhance project accuracy and long-term maintenance efficiency.</p>
                    </div>
                </div>
                <div class="gqx-timeline-item-3z9">
                    <div class="gqx-timeline-year-8m1">2020</div>
                    <div class="gqx-timeline-content-6p4">
                        <h3>Innovation Leadership</h3>
                        <p>Today, GameQXHub continues to lead the industry with innovative solutions, award-winning projects, and a commitment to creating outdoor spaces that enhance quality of life while respecting environmental stewardship.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="team" class="gqx-team-section-8x9">
            <div class="gqx-section-wrapper-5k9">
                <h2 class="gqx-section-title-8n7">Meet Our Team</h2>
                <div class="gqx-team-grid-5w3">
                    <div class="gqx-team-card-2p7">
                        <div class="gqx-team-image-9m4" style="background-image: url('https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=200');"></div>
                        <h3>Sarah Mitchell</h3>
                        <p><strong>Lead Design Architect</strong></p>
                        <p>With over 15 years of experience in landscape architecture, Sarah leads our design team with expertise in sustainable design and innovative outdoor solutions.</p>
                    </div>
                    <div class="gqx-team-card-2p7">
                                                <div class="gqx-team-image-9m4" style="background-image: url('https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=200');"></div>
                        <h3>Michael Rodriguez</h3>
                        <p><strong>Project Manager</strong></p>
                        <p>Michael oversees project execution with meticulous attention to detail, ensuring every installation meets our high standards for quality and client satisfaction.</p>
                    </div>
                    <div class="gqx-team-card-2p7">
                        <div class="gqx-team-image-9m4" style="background-image: url('https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=200');"></div>
                        <h3>Jennifer Chen</h3>
                        <p><strong>Horticulture Specialist</strong></p>
                        <p>Jennifer brings extensive knowledge of plant science and environmental systems to create thriving landscapes that flourish in local climate conditions.</p>
                    </div>
                    <div class="gqx-team-card-2p7">
                        <div class="gqx-team-image-9m4" style="background-image: url('https://images.pexels.com/photos/1105766/pexels-photo-1105766.jpeg?auto=compress&cs=tinysrgb&w=200');"></div>
                        <h3>David Thompson</h3>
                        <p><strong>Construction Supervisor</strong></p>
                        <p>David leads our installation crews with decades of experience in hardscape construction and outdoor structure development for lasting durability.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="reviews" class="gqx-reviews-section-4w8">
            <div class="gqx-section-wrapper-5k9">
                <h2 class="gqx-section-title-8n7" style="color: white;">Client Reviews</h2>
                <div class="gqx-reviews-grid-7n2">
                    <div class="gqx-review-card-9q5">
                        <div class="gqx-review-stars-3k8">★★★★★</div>
                        <p>"GameQXHub transformed our backyard into an amazing outdoor living space. The attention to detail and professional service exceeded our expectations. The team was knowledgeable and completed the project on schedule."</p>
                        <div class="gqx-reviewer-name-6t7">- Amanda Johnson</div>
                    </div>
                    <div class="gqx-review-card-9q5">
                        <div class="gqx-review-stars-3k8">★★★★★</div>
                        <p>"Outstanding work on our commercial property landscaping. The design perfectly complements our building architecture and has received numerous compliments from clients and visitors. Highly recommended for any exterior project."</p>
                        <div class="gqx-reviewer-name-6t7">- Robert Martinez</div>
                    </div>
                    <div class="gqx-review-card-9q5">
                        <div class="gqx-review-stars-3k8">★★★★★</div>
                        <p>"The sustainable landscaping solutions provided by GameQXHub have significantly reduced our water usage while creating a beautiful garden environment. Their expertise in native plants is impressive and the results speak for themselves."</p>
                        <div class="gqx-reviewer-name-6t7">- Lisa Park</div>
                    </div>
                    <div class="gqx-review-card-9q5">
                        <div class="gqx-review-stars-3k8">★★★★★</div>
                        <p>"From initial consultation to project completion, GameQXHub demonstrated professionalism and creativity. Our new patio and water feature have become the focal point of our outdoor entertaining space."</p>
                        <div class="gqx-reviewer-name-6t7">- Thomas Wilson</div>
                    </div>
                    <div class="gqx-review-card-9q5">
                        <div class="gqx-review-stars-3k8">★★★★★</div>
                        <p>"Exceptional service and quality workmanship. The team handled our complex hillside landscaping project with skill and innovation. The final result has dramatically improved our property value and curb appeal."</p>
                        <div class="gqx-reviewer-name-6t7">- Maria Garcia</div>
                    </div>
                    <div class="gqx-review-card-9q5">
                        <div class="gqx-review-stars-3k8">★★★★★</div>
                        <p>"GameQXHub's maintenance program keeps our commercial landscape looking pristine year-round. Their proactive approach and seasonal adjustments ensure our property always makes a positive impression on customers."</p>
                        <div class="gqx-reviewer-name-6t7">- Kevin Brown</div>
                        <div style="margin-top: 1rem;">
                            <a href="#contact" class="gqx-cta-button-7x4" style="font-size: 0.9rem; padding: 0.7rem 1.5rem;">Click Here to Continue</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="gqx-section-wrapper-5k9">
            <h2 class="gqx-section-title-8n7">Contact Information</h2>
            <div class="gqx-services-grid-3m7">
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">📍</div>
                    <h3 class="gqx-service-title-6w5">Visit Our Office</h3>
                    <p>2847 Riverside Drive<br>
                    Portland, Oregon 97205<br>
                    United States</p>
                </div>
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">📞</div>
                    <h3 class="gqx-service-title-6w5">Call Us Today</h3>
                    <p>Phone: <a href="tel:+15039847621" class="gqx-phone-link-7w1">(503) 984-7621</a><br>
                    Fax: (503) 984-7622<br>
                    Emergency: (503) 984-7623</p>
                </div>
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">✉️</div>
                    <h3 class="gqx-service-title-6w5">Email Contact</h3>
                    <p>info@gameqxhub.com<br>
                    projects@gameqxhub.com<br>
                    support@gameqxhub.com</p>
                </div>
                <div class="gqx-service-card-8p2">
                    <div class="gqx-service-icon-4r1">🕒</div>
                    <h3 class="gqx-service-title-6w5">Business Hours</h3>
                    <p>Monday - Friday: 8:00 AM - 6:00 PM<br>
                    Saturday: 9:00 AM - 4:00 PM<br>
                    Sunday: By Appointment</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="gqx-footer-container-8z3">
        <div class="gqx-footer-grid-5r9">
            <div class="gqx-footer-section-2m4">
                <h3>GameQXHub</h3>
                <p>Professional exterior design solutions for residential and commercial properties. Creating beautiful, sustainable outdoor environments that enhance property value and quality of life.</p>
            </div>
            <div class="gqx-footer-section-2m4">
                <h3>Quick Links</h3>
                <p><a href="#services">Our Services</a></p>
                <p><a href="#about">About Us</a></p>
                <p><a href="#specialties">Specialties</a></p>
                <p><a href="#process">Design Process</a></p>
                <p><a href="#history">Company History</a></p>
            </div>
            <div class="gqx-footer-section-2m4">
                <h3>Services</h3>
                <p><a href="#services">Residential Landscaping</a></p>
                <p><a href="#services">Commercial Exteriors</a></p>
                <p><a href="#services">Sustainable Solutions</a></p>
                <p><a href="#services">Water Features</a></p>
                <p><a href="#services">Maintenance Programs</a></p>
            </div>
            <div class="gqx-footer-section-2m4">
                <h3>Contact Info</h3>
                <p>2847 Riverside Drive<br>Portland, OR 97205</p>
                <p>Phone: <a href="tel:+15039847621" class="gqx-phone-link-7w1">(503) 984-7621</a></p>
                <p>Email: info@gameqxhub.com</p>
                <p><a href="#" onclick="showModal('privacy')">Privacy Policy</a></p>
                <p><a href="#" onclick="showModal('terms')">Terms of Service</a></p>
            </div>
        </div>
        <div class="gqx-copyright-1x6">
            <p>© 2024 GameQXHub. All rights reserved. Professional exterior design services.</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="gqx-modal-overlay-4p8">
        <div class="gqx-modal-content-9k3">
            <button class="gqx-modal-close-6t2" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Last updated: January 2024</strong></p>
            
            <h3>Information We Collect</h3>
            <p>GameQXHub collects information you provide directly to us, such as when you contact us for services, request consultations, or communicate with our team. This may include your name, email address, phone number, property address, and project details.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide exterior design services, communicate about projects, send service updates, respond to inquiries, and improve our services. We may also use your information to comply with legal obligations and protect our rights.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy. We may share information with service providers who assist us in operating our business and serving our clients.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is completely secure.</p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about this Privacy Policy, please contact us at info@gameqxhub.com or (503) 984-7621.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="gqx-modal-overlay-4p8">
        <div class="gqx-modal-content-9k3">
            <button class="gqx-modal-close-6t2" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Last updated: January 2024</strong></p>
            
            <h3>Service Agreement</h3>
            <p>By engaging GameQXHub for exterior design services, you agree to these terms and conditions. Our services include consultation, design development, project planning, and implementation as outlined in individual project agreements.</p>
            
            <h3>Project Scope and Changes</h3>
            <p>Project scope will be defined in written agreements. Any changes to the original scope may result in additional costs and timeline adjustments. All changes must be approved in writing by both parties.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment schedules will be established in project agreements. Payments are due according to the agreed schedule. Late payments may result in project delays and additional fees as specified in individual contracts.</p>
            
            <h3>Warranties and Guarantees</h3>
            <p>We provide warranties on our workmanship and materials as specified in project agreements. Warranty terms vary by project type and materials used. Natural elements and weather conditions may affect plant establishment and growth.</p>
            
            <h3>Limitation of Liability</h3>
            <p>Our liability is limited to the value of services provided. We are not responsible for indirect, consequential, or incidental damages. Some jurisdictions do not allow limitation of liability, so these limitations may not apply to you.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these terms, contact us at info@gameqxhub.com or (503) 984-7621.</p>
        </div>
    </div>

    <script>
        function showModal(type) {
            document.getElementById(type + '-modal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(type) {
            document.getElementById(type + '-modal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('gqx-modal-overlay-4p8')) {
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.gqx-header-container-9x4');
            if (window.scrollY > 100) {
                header.style.backgroundColor = 'rgba(44, 62, 80, 0.95)';
                header.style.backdropFilter = 'blur(10px)';
            } else {
                header.style.backgroundColor = '#2c3e50';
                header.style.backdropFilter = 'none';
            }
        });

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe service cards and other elements
        document.querySelectorAll('.gqx-service-card-8p2, .gqx-specialty-card-7p3, .gqx-process-step-4n5, .gqx-team-card-2p7, .gqx-review-card-9q5').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Add loading animation to CTA buttons
        document.querySelectorAll('.gqx-cta-button-7x4').forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.getAttribute('href').startsWith('#')) {
                    return; // Let normal scroll behavior happen
                }
                
                const originalText = this.textContent;
                this.textContent = 'Loading...';
                this.style.opacity = '0.7';
                
                setTimeout(() => {
                    this.textContent = originalText;
                    this.style.opacity = '1';
                }, 1500);
            });
        });

        // Add hover effects to timeline items
        document.querySelectorAll('.gqx-timeline-item-3z9').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.querySelector('.gqx-timeline-year-8m1').style.transform = 'scale(1.1)';
                this.querySelector('.gqx-timeline-content-6p4').style.transform = 'translateX(10px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.querySelector('.gqx-timeline-year-8m1').style.transform = 'scale(1)';
                this.querySelector('.gqx-timeline-content-6p4').style.transform = 'translateX(0)';
            });
        });

        // Add dynamic year to copyright
        document.querySelector('.gqx-copyright-1x6 p').innerHTML = 
            `© ${new Date().getFullYear()} GameQXHub. All rights reserved. Professional exterior design services.`;

        // Add form validation for contact interactions
        function validateContact() {
            const phone = document.querySelector('.gqx-phone-link-7w1');
            phone.addEventListener('click', function() {
                console.log('Contact initiated via phone');
            });
        }

        // Initialize contact validation
        validateContact();

        // Add responsive menu toggle for mobile
        function createMobileMenu() {
            const nav = document.querySelector('.gqx-nav-wrapper-7k2');
            const menuToggle = document.createElement('button');
            menuToggle.innerHTML = '☰';
            menuToggle.style.cssText = `
                display: none;
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
                @media (max-width: 768px) { display: block; }
            `;
            
            nav.appendChild(menuToggle);
            
            menuToggle.addEventListener('click', function() {
                const menu = document.querySelector('.gqx-nav-menu-3p1');
                menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
            });
        }

        // Initialize mobile menu
        createMobileMenu();
    </script>
</body>
</html>

