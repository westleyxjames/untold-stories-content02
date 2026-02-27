<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="TaleDaily - Your trusted source for daily trending stories, real-life experiences, and meaningful narratives from across the United States.">
  <title>TaleDaily - Daily Trending Stories & Real-Life Experiences</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="header-content">
      <a href="index.html" class="logo">TaleDaily</a>
      
      <nav class="nav">
        <a href="index.html">Home</a>
        <a href="about.html">About Us</a>
        <a href="stories.html">Stories</a>
        <a href="contact.html">Contact</a>
      </nav>
      
      <button id="mobile-menu-btn" class="mobile-menu-btn" aria-label="Toggle menu">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="3" y1="12" x2="21" y2="12"/>
          <line x1="3" y1="6" x2="21" y2="6"/>
          <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>
    </div>
    
    <nav id="mobile-menu" class="mobile-menu">
      <a href="index.html">Home</a>
      <a href="about.html">About Us</a>
      <a href="stories.html">Stories</a>
      <a href="contact.html">Contact</a>
    </nav>
  </header>

  <!-- Hero Carousel -->
  <section class="hero-carousel">
    <div class="carousel-slide active">
      <img src="https://images.unsplash.com/photo-1719159381916-062fa9f435a6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Teacher Who Changed 10,000 Lives Through Free Coding Classes">
      <div class="carousel-overlay"></div>
      <div class="carousel-content">
        <div class="carousel-content-inner">
          <span class="carousel-category">Real Stories</span>
          <h2 class="carousel-title">The Teacher Who Changed 10,000 Lives Through Free Coding Classes</h2>
          <p class="carousel-excerpt">A retired software engineer in Texas transforms underserved communities by teaching coding skills completely free of charge.</p>
          <a href="story.html?id=hero-1" class="carousel-btn">
            Read Full Story
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"/>
              <polyline points="12 5 19 12 12 19"/>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="carousel-slide">
      <img src="https://images.unsplash.com/photo-1758941192772-6737563a4386?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Why Millions of Americans Are Embracing the 'Slow Morning' Movement">
      <div class="carousel-overlay"></div>
      <div class="carousel-content">
        <div class="carousel-content-inner">
          <span class="carousel-category">Lifestyle</span>
          <h2 class="carousel-title">Why Millions of Americans Are Embracing the 'Slow Morning' Movement</h2>
          <p class="carousel-excerpt">The latest wellness trend sweeping the nation involves waking up earlier—but doing absolutely nothing productive.</p>
          <a href="story.html?id=hero-2" class="carousel-btn">
            Read Full Story
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"/>
              <polyline points="12 5 19 12 12 19"/>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="carousel-slide">
      <img src="https://images.unsplash.com/photo-1766874161249-9df2743a2bbe?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Mysterious Town Where Everyone Speaks in Rhyme Every Tuesday">
      <div class="carousel-overlay"></div>
      <div class="carousel-content">
        <div class="carousel-content-inner">
          <span class="carousel-category">Culture</span>
          <h2 class="carousel-title">The Mysterious Town Where Everyone Speaks in Rhyme Every Tuesday</h2>
          <p class="carousel-excerpt">Population 3,000. Every Tuesday, the entire town communicates only in rhyming couplets. Visitors are baffled.</p>
          <a href="story.html?id=hero-3" class="carousel-btn">
            Read Full Story
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"/>
              <polyline points="12 5 19 12 12 19"/>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="carousel-slide">
      <img src="https://images.unsplash.com/photo-1697026993856-261121bb5025?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="This 19-Year-Old Turned His Grandmother's Recipe Into a $50M Business">
      <div class="carousel-overlay"></div>
      <div class="carousel-content">
        <div class="carousel-content-inner">
          <span class="carousel-category">Trending</span>
          <h2 class="carousel-title">This 19-Year-Old Turned His Grandmother's Recipe Into a $50M Business</h2>
          <p class="carousel-excerpt">College dropout Jake Morrison built an empire from his grandmother's secret sauce—literally.</p>
          <a href="story.html?id=hero-4" class="carousel-btn">
            Read Full Story
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"/>
              <polyline points="12 5 19 12 12 19"/>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="carousel-slide">
      <img src="https://images.unsplash.com/photo-1739830889325-54b156f92c58?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Secret Underground Library Where Banned Books Find New Life">
      <div class="carousel-overlay"></div>
      <div class="carousel-content">
        <div class="carousel-content-inner">
          <span class="carousel-category">Culture</span>
          <h2 class="carousel-title">The Secret Underground Library Where Banned Books Find New Life</h2>
          <p class="carousel-excerpt">In response to rising book bans, activists have created a clandestine library system operating in 47 states.</p>
          <a href="story.html?id=hero-5" class="carousel-btn">
            Read Full Story
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"/>
              <polyline points="12 5 19 12 12 19"/>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <!-- Navigation -->
    <button class="carousel-nav prev" aria-label="Previous slide">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="15 18 9 12 15 6"/>
      </svg>
    </button>
    <button class="carousel-nav next" aria-label="Next slide">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="9 18 15 12 9 6"/>
      </svg>
    </button>

    <!-- Dots -->
    <div class="carousel-dots">
      <button class="carousel-dot active"></button>
      <button class="carousel-dot"></button>
      <button class="carousel-dot"></button>
      <button class="carousel-dot"></button>
      <button class="carousel-dot"></button>
    </div>
  </section>

  <!-- Featured Stories -->
  <section class="section bg-white">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Featured Stories</h2>
        <p class="section-subtitle">Hand-picked stories that matter. Real experiences, trending topics, and captivating narratives.</p>
      </div>

      <div class="grid grid-cols-1 grid-cols-2 grid-cols-3">
        <a href="story.html?id=featured-1" class="story-card-featured">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1748636879951-f4a4a7a2b794?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Why Gen Z Is Ditching Smartphones for Flip Phones">
            <span class="story-category-badge">Lifestyle</span>
          </div>
          <div class="story-card-content">
            <h3 class="story-title">Why Gen Z Is Ditching Smartphones for Flip Phones</h3>
            <p class="story-excerpt">The newest trend among young Americans? Going back to 'dumb phones' to reclaim their attention and mental health.</p>
            <div class="story-footer">
              <div class="story-author">
                <p class="story-author-name">Alex Thompson</p>
                <p class="story-date">Feb 2, 2026</p>
              </div>
              <span class="read-more-btn">
                Read More
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                  <polyline points="12 5 19 12 12 19"/>
                </svg>
              </span>
            </div>
          </div>
        </a>

        <a href="story.html?id=featured-2" class="story-card-featured">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1708667018464-db030d6b7d19?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Couple Who Bought a Ghost Town">
            <span class="story-category-badge">Real Stories</span>
          </div>
          <div class="story-card-content">
            <h3 class="story-title">The Couple Who Bought a Ghost Town and Made It a Thriving Community</h3>
            <p class="story-excerpt">They purchased an abandoned mining town for $1.4 million. Now 200 people call it home.</p>
            <div class="story-footer">
              <div class="story-author">
                <p class="story-author-name">Marcus Johnson</p>
                <p class="story-date">Feb 1, 2026</p>
              </div>
              <span class="read-more-btn">
                Read More
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                  <polyline points="12 5 19 12 12 19"/>
                </svg>
              </span>
            </div>
          </div>
        </a>

        <a href="story.html?id=featured-3" class="story-card-featured">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1761441734637-8d82863f869b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Inside the Booming Business of Professional Cuddling">
            <span class="story-category-badge">Lifestyle</span>
          </div>
          <div class="story-card-content">
            <h3 class="story-title">Inside the Booming Business of Professional Cuddling</h3>
            <p class="story-excerpt">Certified cuddlers are charging $80/hour for platonic touch. And business is booming.</p>
            <div class="story-footer">
              <div class="story-author">
                <p class="story-author-name">Samantha Lee</p>
                <p class="story-date">Jan 31, 2026</p>
              </div>
              <span class="read-more-btn">
                Read More
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                  <polyline points="12 5 19 12 12 19"/>
                </svg>
              </span>
            </div>
          </div>
        </a>

        <a href="story.html?id=featured-4" class="story-card-featured">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1663608634752-759c82eda095?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The High School Dropout Who Became America's Top Truffle Hunter">
            <span class="story-category-badge">Real Stories</span>
          </div>
          <div class="story-card-content">
            <h3 class="story-title">The High School Dropout Who Became America's Top Truffle Hunter</h3>
            <p class="story-excerpt">At 24, he's making $300,000 a year finding rare mushrooms in the Oregon wilderness.</p>
            <div class="story-footer">
              <div class="story-author">
                <p class="story-author-name">Rachel Green</p>
                <p class="story-date">Jan 30, 2026</p>
              </div>
              <span class="read-more-btn">
                Read More
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                  <polyline points="12 5 19 12 12 19"/>
                </svg>
              </span>
            </div>
          </div>
        </a>

        <a href="story.html?id=featured-5" class="story-card-featured">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1640687997745-11fd29b470a5?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Why Americans Are Hosting 'Dinner Party for Strangers' Events">
            <span class="story-category-badge">Culture</span>
          </div>
          <div class="story-card-content">
            <h3 class="story-title">Why Americans Are Hosting 'Dinner Party for Strangers' Events</h3>
            <p class="story-excerpt">A new social movement is fighting loneliness one meal at a time.</p>
            <div class="story-footer">
              <div class="story-author">
                <p class="story-author-name">Omar Hassan</p>
                <p class="story-date">Jan 29, 2026</p>
              </div>
              <span class="read-more-btn">
                Read More
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                  <polyline points="12 5 19 12 12 19"/>
                </svg>
              </span>
            </div>
          </div>
        </a>

        <a href="story.html?id=featured-6" class="story-card-featured">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1759716705272-8d1697eccf7a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Mystery of the Neighborhood Where No One Gets Sick">
            <span class="story-category-badge">Trending</span>
          </div>
          <div class="story-card-content">
            <h3 class="story-title">The Mystery of the Neighborhood Where No One Gets Sick</h3>
            <p class="story-excerpt">Scientists are studying a California community with inexplicably low disease rates.</p>
            <div class="story-footer">
              <div class="story-author">
                <p class="story-author-name">Dr. Linda Chen</p>
                <p class="story-date">Jan 28, 2026</p>
              </div>
              <span class="read-more-btn">
                Read More
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                  <polyline points="12 5 19 12 12 19"/>
                </svg>
              </span>
            </div>
          </div>
        </a>

        <a href="story.html?id=featured-7" class="story-card-featured">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1758599543113-3de73604e916?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="This Woman Turned Her Fired Experience Into a $10M Career Coaching Empire">
            <span class="story-category-badge">Real Stories</span>
          </div>
          <div class="story-card-content">
            <h3 class="story-title">This Woman Turned Her Fired Experience Into a $10M Career Coaching Empire</h3>
            <p class="story-excerpt">After being fired at 43, Cheryl Davis built the country's most successful career pivot program.</p>
            <div class="story-footer">
              <div class="story-author">
                <p class="story-author-name">Kevin Martinez</p>
                <p class="story-date">Jan 27, 2026</p>
              </div>
              <span class="read-more-btn">
                Read More
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                  <polyline points="12 5 19 12 12 19"/>
                </svg>
              </span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Ad Section 1 - After Featured Stories -->
  <section class="section" style="padding: 2rem 0; background-color: var(--color-gray-50);">
    <div class="container">
      <div style="display: flex; justify-content: center; align-items: center;">
        <!-- Ad snippet -->
        <div id="google_ads_iframe_/1234567/Ad_Unit_69756__container__" 
             style="border:0; position:relative; z-index:9999; clear:both; width:300px; height:250px;">
          
          <iframe
            id="google_ads_iframe_/1234567/Ad_Unit_69756"
            name="google_ads_iframe_/1234567/Ad_Unit_69756"
            title="Advertisement"
            width="300"
            height="250"
            scrolling="no"
            marginwidth="0"
            marginheight="0"
            frameborder="0"
            aria-label="Advertisement"
            tabindex="0"
            data-google-container-id="1"
            style="border:0;vertical-align:bottom;">
          </iframe>
          
          <div style="position:absolute; left:0; top:0; width:300px; height:250px; overflow:hidden;">
            <a href="https://www.googleadservices.com/pagead/aclk?sa=L&#038;ai=CNo0je2ioZ5LEF9SEssUPjKas-QnH6fSQfael9-ezE-LqtLX5ARABIPazwFdgpYCAgJgBoAGv7PPfAsgBCakCk4ji181TsT7gAgCoAwHIAwqqBLkCT9AV8g9eGRTZ8-V1KDvMBvmDbWy5RssBvFrXZXkabPIKyEE3Ta54lsUXqGk7TwtjwrTZbBn1aN7BlAl5id8_FFjW5hoeTd5eiJUeAmDKjF9m56ORg74_dW0FMqbgodC0KB3pfkhKZVhXqdni5LuP1_P_EJ01dL8r7xdwAzfmJZL9KXW1-bU2OClSkCD8n2zh3JlWWOC0Ha-q9pPrkLoPfZfrJmNbB8TtWYabFcVxpcl9qNomgAgjtg48fb79KTJ4VzcMTWtCvLd2dmK0EuHKWZiPdpOy_RbvRbONU5EYuSu6mn9qqLvZy8SZ6hQ5sSe3M6lxjuHMDdKUcLJMaB4yjAesoim9478DZhNkxR83KJ7vRA6KJh1iVvY3cpkd7eLueniZrTJDWlU1HsTMa9V8-DZD8GURT1AsEsAEvYSCw4MF4AQBiAXb7NrUUaAGLoAHuZOMoAGoB9XJG6gH2baxAqgHpr4bqAeOzhuoB5PYG6gH8OAbqAfulrECqAf-nrECqAevvrECqAeaBqgH89EbqAeW2BuoB6qbsQKoB-C9sQKoB_-esQKoB9-fsQKoB8qpsQKoB-ulsQKoB-qxsQKoB5m1sQKoB763sQKoB_jCsQKoB_vCsQLYBwDSCCcIgGEQARidATICigI6C4BAgMCAgICgqIACSL39wTpYjN-Pope2iwOxCU2OB5nz65UKgAoDmAsByAsBgAwB2gwQCgoQ4Kza0aLckKMSEgIBA6oNAkFVyA0B4g0TCNqSkKKXtosDFVSCrAIdDBMrn-oNEwjAqpKil7aLAxVUgqwCHQwTK5_YEwzQFQGYFgH4FgGAFwGyFwIYAboXAjgBshgJEgKxXxguIgEA0BgB&#038;ae=1&#038;ase=2&#038;gclid=EAIaIQobChMI0u2Sope2iwMVVIKsAh0MEyufEAEYASAAEgI7VfD_BwE&#038;num=1&#038;cid=CAQSPACjtLzMHxMoKhlHw8DPXM2FcdwmfODJ6pOWzmpdKCohpk_kgwZFbaCeoBIVxdlFkg-VQ1eQvC7YSofvpBgB&#038;sig=AOD64_0egsY2vp1KwiBEiX8tBeB1AsaaFA&#038;client=ca-pub-8350239217297787&#038;rf=4&#038;nb=0&#038;adurl=https%3A%2F%2Fnba.com" target="_blank" 
               style="display:inline-block; width:300px; height:250px;">
              <img loading="lazy" decoding="async" src="https://majormirror.com/wp-content/plugins/google-ads-manager/media/ad_67a87591eb1dc.jpg?rnd=6980a6eed4d1d" alt="Advertisement" width="300" height="250" 
                   style="border:0; display:block;" />
            </a>
          </div>
          
          <script id="googleActiveViewDisplayScript" 
                  src="https://pagead2.googlesyndication.com/pagead/managed/js/activeview/current/ufs_web_display.js">
          </script>
          
          <style>
            #google_ads_iframe_/1234567/Ad_Unit_69756__container__ {
              background: transparent;
            }
            #google_ads_iframe_/1234567/Ad_Unit_69756 {
              display: block;
            }
          </style>
          
          <div style="width:0; height:0; overflow:hidden;">
            <img loading="lazy" decoding="async" src="https://securepubads.g.doubleclick.net/pcs/view?xai=ImpressionPixel69756"
                 width="1" height="1" style="border:0; display:none;" alt="" />
          </div>
          
          <!-- Inline styles for ad icons -->
          <style>
            .top-right-icons {
              position: absolute;
              top: 0;
              right: 0;
              display: flex;
              align-items: flex-start;
              gap: 0;
              z-index: 100;
            }
            .top-right-icons a,
            .top-right-icons img {
              margin: 0;
              padding: 0;
              border: none;
              display: block;
            }
            #privacy_icon img {
              width: 19px;
              height: 15px;
            }
            #close_button {
              width: 15px;
              height: 15px;
              cursor: pointer;
            }
          </style>
          
          <!-- Ad icons container -->
          <div class="top-right-icons">
            <a id="privacy_icon" class="privacy_out" target="_blank" 
               href="https://privacy.as.criteo.com/adchoices?cppv=3&amp;cpp=SKY4IyI2W_sYaScStDts3SL3MGBBgClvIM9QtYdpfMbWKHduihNiZ7Jj2oXXXfnXVjso9RGbqvgN7hQOhzvm9cK4XG4THcOEOjQ9krfJPwPr058Uq6IYB9TGoOqg1TqbfRMpEWO5XJdXwfqJdTa5xj7uY1M">
              <img decoding="async" src="https://static.criteo.net/flash/icon/privacy_small.svg" alt="Privacy">
            </a>
            <img decoding="async" id="close_button" 
                 src="https://static.criteo.net/flash/icon/close_button.svg" 
                 alt="Close">
          </div>
        </div>
        <!-- End Ad snippet -->
      </div>
    </div>
  </section>

  <!-- How We Cover Stories -->
  <section class="section bg-gradient-blue-purple">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">How We Cover Stories</h2>
        <p class="section-subtitle">Our editorial process ensures every story is authentic, well-researched, and engaging.</p>
      </div>

      <div class="process-grid">
        <div class="process-step">
          <div class="process-icon" style="background-color: var(--color-blue-600);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
              <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
          </div>
          <h3>Trend Discovery</h3>
          <p>Monitoring what's trending across the USA</p>
        </div>

        <div class="process-step">
          <div class="process-icon" style="background-color: var(--color-purple-600);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
          </div>
          <h3>Research & Verification</h3>
          <p>Fact-checking and context building</p>
        </div>

        <div class="process-step">
          <div class="process-icon" style="background-color: var(--color-pink-600);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
          </div>
          <h3>Storytelling</h3>
          <p>Engaging, reader-friendly narratives</p>
        </div>

        <div class="process-step">
          <div class="process-icon" style="background-color: var(--color-indigo-600);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
            </svg>
          </div>
          <h3>Visual Selection</h3>
          <p>Relevant and high-quality imagery</p>
        </div>

        <div class="process-step">
          <div class="process-icon" style="background-color: var(--color-green-600);">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
          </div>
          <h3>Daily Publishing</h3>
          <p>Fresh stories published every day</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Ad Section 2 - After How We Cover Stories -->
  <section class="section" style="padding: 2rem 0; background-color: var(--color-white);">
    <div class="container">
      <div style="display: flex; justify-content: center; align-items: center;">
        <!-- Ad snippet -->
        <div id="google_ads_iframe_/1234567/Ad_Unit_45082__container__" 
             style="border:0; position:relative; z-index:9999; clear:both; width:300px; height:250px;">
          
          <iframe
            id="google_ads_iframe_/1234567/Ad_Unit_45082"
            name="google_ads_iframe_/1234567/Ad_Unit_45082"
            title="Advertisement"
            width="300"
            height="250"
            scrolling="no"
            marginwidth="0"
            marginheight="0"
            frameborder="0"
            aria-label="Advertisement"
            tabindex="0"
            data-google-container-id="1"
            style="border:0;vertical-align:bottom;">
          </iframe>
          
          <div style="position:absolute; left:0; top:0; width:300px; height:250px; overflow:hidden;">
            <a href="https://www.googleadservices.com/pagead/aclk?sa=L&#038;ai=CNo0je2ioZ5LEF9SEssUPjKas-QnH6fSQfael9-ezE-LqtLX5ARABIPazwFdgpYCAgJgBoAGv7PPfAsgBCakCk4ji181TsT7gAgCoAwHIAwqqBLkCT9AV8g9eGRTZ8-V1KDvMBvmDbWy5RssBvFrXZXkabPIKyEE3Ta54lsUXqGk7TwtjwrTZbBn1aN7BlAl5id8_FFjW5hoeTd5eiJUeAmDKjF9m56ORg74_dW0FMqbgodC0KB3pfkhKZVhXqdni5LuP1_P_EJ01dL8r7xdwAzfmJZL9KXW1-bU2OClSkCD8n2zh3JlWWOC0Ha-q9pPrkLoPfZfrJmNbB8TtWYabFcVxpcl9qNomgAgjtg48fb79KTJ4VzcMTWtCvLd2dmK0EuHKWZiPdpOy_RbvRbONU5EYuSu6mn9qqLvZy8SZ6hQ5sSe3M6lxjuHMDdKUcLJMaB4yjAesoim9478DZhNkxR83KJ7vRA6KJh1iVvY3cpkd7eLueniZrTJDWlU1HsTMa9V8-DZD8GURT1AsEsAEvYSCw4MF4AQBiAXb7NrUUaAGLoAHuZOMoAGoB9XJG6gH2baxAqgHpr4bqAeOzhuoB5PYG6gH8OAbqAfulrECqAf-nrECqAevvrECqAeaBqgH89EbqAeW2BuoB6qbsQKoB-C9sQKoB_-esQKoB9-fsQKoB8qpsQKoB-ulsQKoB-qxsQKoB5m1sQKoB763sQKoB_jCsQKoB_vCsQLYBwDSCCcIgGEQARidATICigI6C4BAgMCAgICgqIACSL39wTpYjN-Pope2iwOxCU2OB5nz65UKgAoDmAsByAsBgAwB2gwQCgoQ4Kza0aLckKMSEgIBA6oNAkFVyA0B4g0TCNqSkKKXtosDFVSCrAIdDBMrn-oNEwjAqpKil7aLAxVUgqwCHQwTK5_YEwzQFQGYFgH4FgGAFwGyFwIYAboXAjgBshgJEgKxXxguIgEA0BgB&#038;ae=1&#038;ase=2&#038;gclid=EAIaIQobChMI0u2Sope2iwMVVIKsAh0MEyufEAEYASAAEgI7VfD_BwE&#038;num=1&#038;cid=CAQSPACjtLzMHxMoKhlHw8DPXM2FcdwmfODJ6pOWzmpdKCohpk_kgwZFbaCeoBIVxdlFkg-VQ1eQvC7YSofvpBgB&#038;sig=AOD64_0egsY2vp1KwiBEiX8tBeB1AsaaFA&#038;client=ca-pub-8350239217297787&#038;rf=4&#038;nb=0&#038;adurl=https%3A%2F%2Flifehackguru.com" target="_blank" 
               style="display:inline-block; width:300px; height:250px;">
              <img loading="lazy" decoding="async" src="https://majormirror.com/wp-content/plugins/google-ads-manager/media/ad_67a874f89a1c2.jpg?rnd=6980a6eed52df" alt="Advertisement" width="300" height="250" 
                   style="border:0; display:block;" />
            </a>
          </div>
          
          <script id="googleActiveViewDisplayScript2" 
                  src="https://pagead2.googlesyndication.com/pagead/managed/js/activeview/current/ufs_web_display.js">
          </script>
          
          <style>
            #google_ads_iframe_/1234567/Ad_Unit_45082__container__ {
              background: transparent;
            }
            #google_ads_iframe_/1234567/Ad_Unit_45082 {
              display: block;
            }
          </style>
          
          <div style="width:0; height:0; overflow:hidden;">
            <img loading="lazy" decoding="async" src="https://securepubads.g.doubleclick.net/pcs/view?xai=ImpressionPixel45082"
                 width="1" height="1" style="border:0; display:none;" alt="" />
          </div>
          
          <!-- Inline styles for ad icons -->
          <style>
            .top-right-icons-2 {
              position: absolute;
              top: 0;
              right: 0;
              display: flex;
              align-items: flex-start;
              gap: 0;
              z-index: 100;
            }
            .top-right-icons-2 a,
            .top-right-icons-2 img {
              margin: 0;
              padding: 0;
              border: none;
              display: block;
            }
            #privacy_icon_2 img {
              width: 19px;
              height: 15px;
            }
            #close_button_2 {
              width: 15px;
              height: 15px;
              cursor: pointer;
            }
          </style>
          
          <!-- Ad icons container -->
          <div class="top-right-icons-2">
            <a id="privacy_icon_2" class="privacy_out" target="_blank" 
               href="https://privacy.as.criteo.com/adchoices?cppv=3&amp;cpp=SKY4IyI2W_sYaScStDts3SL3MGBBgClvIM9QtYdpfMbWKHduihNiZ7Jj2oXXXfnXVjso9RGbqvgN7hQOhzvm9cK4XG4THcOEOjQ9krfJPwPr058Uq6IYB9TGoOqg1TqbfRMpEWO5XJdXwfqJdTa5xj7uY1M">
              <img decoding="async" src="https://static.criteo.net/flash/icon/privacy_small.svg" alt="Privacy">
            </a>
            <img decoding="async" id="close_button_2" 
                 src="https://static.criteo.net/flash/icon/close_button.svg" 
                 alt="Close">
          </div>
        </div>
        <!-- End Ad snippet -->
      </div>
    </div>
  </section>

  <!-- Mixed Dose of Stories -->
  <section class="section bg-white">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Mixed Dose of Stories</h2>
        <p class="section-subtitle">A diverse collection of lifestyle, culture, and trending stories from across America.</p>
      </div>

      <div class="masonry-grid">
        <a href="story.html?id=mixed-1" class="story-card">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1622069118219-a25abb10267e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Viral 'Silent Walking' Trend">
          </div>
          <div class="story-card-content">
            <span class="story-category">Lifestyle</span>
            <h3 class="story-title">The Viral 'Silent Walking' Trend: No Podcasts, No Music, Just Thoughts</h3>
            <p class="story-excerpt">Millions are discovering the lost art of walking without any audio stimulation.</p>
            <div class="story-meta">
              <span>Bethany Cole</span>
              <span>Feb 2</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=mixed-2" class="story-card">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1592151450113-bdf5982da169?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Man Who Lives in 7 Different Cities">
          </div>
          <div class="story-card-content">
            <span class="story-category">Lifestyle</span>
            <h3 class="story-title">The Man Who Lives in 7 Different Cities Every Year</h3>
            <p class="story-excerpt">Meet the ultimate 'anywhere worker' who has perfected the art of perpetual travel.</p>
            <div class="story-meta">
              <span>Nicole Foster</span>
              <span>Feb 1</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=mixed-3" class="story-card">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1674653760708-f521366e5cde?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Why Librarians Are Suddenly America's Most In-Demand Professionals">
          </div>
          <div class="story-card-content">
            <span class="story-category">Trending</span>
            <h3 class="story-title">Why Librarians Are Suddenly America's Most In-Demand Professionals</h3>
            <p class="story-excerpt">Library science graduates are getting job offers before graduation, with signing bonuses.</p>
            <div class="story-meta">
              <span>Tom Richardson</span>
              <span>Jan 31</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=mixed-4" class="story-card">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1671393759133-781c76bb8f3e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Neighbor Who Leaves Mystery Gifts">
          </div>
          <div class="story-card-content">
            <span class="story-category">Real Stories</span>
            <h3 class="story-title">The Neighbor Who Leaves Mystery Gifts: A Small Town's Delightful Secret</h3>
            <p class="story-excerpt">For 3 years, someone in Mapleton has been leaving anonymous, personalized gifts on doorsteps.</p>
            <div class="story-meta">
              <span>Ashley Brooks</span>
              <span>Jan 30</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=mixed-5" class="story-card">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1758673142162-27000a0fc910?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Inside America's Growing 'Sober Curious' Bar Scene">
          </div>
          <div class="story-card-content">
            <span class="story-category">Culture</span>
            <h3 class="story-title">Inside America's Growing 'Sober Curious' Bar Scene</h3>
            <p class="story-excerpt">Non-alcoholic bars are opening in every major city, serving $15 mocktails to packed crowds.</p>
            <div class="story-meta">
              <span>Chris Anderson</span>
              <span>Jan 29</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=mixed-6" class="story-card">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1615887499556-1799b3022d1a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Grandma Who Became a Gaming Streamer">
          </div>
          <div class="story-card-content">
            <span class="story-category">Trending</span>
            <h3 class="story-title">The Grandma Who Became a Gaming Streamer at 79</h3>
            <p class="story-excerpt">Shirley Curry has 1.2 million YouTube subscribers watching her play Skyrim.</p>
            <div class="story-meta">
              <span>Daniel Kim</span>
              <span>Jan 28</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=mixed-7" class="story-card">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1569698250466-1989f5b43e97?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Town That Banned Smartphones">
          </div>
          <div class="story-card-content">
            <span class="story-category">Culture</span>
            <h3 class="story-title">The Town That Banned Smartphones in Public Places</h3>
            <p class="story-excerpt">Residents of Greenvale voted to restrict phone use in restaurants, stores, and parks.</p>
            <div class="story-meta">
              <span>Stephanie White</span>
              <span>Jan 27</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=mixed-8" class="story-card">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1758274526108-49b7e3fc05aa?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Why Thousands Are Abandoning Gyms for 'Stone Lifting' Workouts">
          </div>
          <div class="story-card-content">
            <span class="story-category">Lifestyle</span>
            <h3 class="story-title">Why Thousands Are Abandoning Gyms for 'Stone Lifting' Workouts</h3>
            <p class="story-excerpt">Ancient strength training using rocks and stones is making a surprising comeback.</p>
            <div class="story-meta">
              <span>Maria Sanchez</span>
              <span>Jan 26</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Ad Section 3 - After Mixed Dose of Stories -->
  <section class="section" style="padding: 2rem 0; background-color: var(--color-gray-50);">
    <div class="container">
      <div style="display: flex; justify-content: center; align-items: center;">
        <!-- Ad snippet -->
        <div id="google_ads_iframe_/1234567/Ad_Unit_69356__container__" 
             style="border:0; position:relative; z-index:9999; clear:both; width:300px; height:250px;">
          
          <iframe
            id="google_ads_iframe_/1234567/Ad_Unit_69356"
            name="google_ads_iframe_/1234567/Ad_Unit_69356"
            title="Advertisement"
            width="300"
            height="250"
            scrolling="no"
            marginwidth="0"
            marginheight="0"
            frameborder="0"
            aria-label="Advertisement"
            tabindex="0"
            data-google-container-id="1"
            style="border:0;vertical-align:bottom;">
          </iframe>
          
          <div style="position:absolute; left:0; top:0; width:300px; height:250px; overflow:hidden;">
            <a href="https://www.googleadservices.com/pagead/aclk?sa=L&#038;ai=CNo0je2ioZ5LEF9SEssUPjKas-QnH6fSQfael9-ezE-LqtLX5ARABIPazwFdgpYCAgJgBoAGv7PPfAsgBCakCk4ji181TsT7gAgCoAwHIAwqqBLkCT9AV8g9eGRTZ8-V1KDvMBvmDbWy5RssBvFrXZXkabPIKyEE3Ta54lsUXqGk7TwtjwrTZbBn1aN7BlAl5id8_FFjW5hoeTd5eiJUeAmDKjF9m56ORg74_dW0FMqbgodC0KB3pfkhKZVhXqdni5LuP1_P_EJ01dL8r7xdwAzfmJZL9KXW1-bU2OClSkCD8n2zh3JlWWOC0Ha-q9pPrkLoPfZfrJmNbB8TtWYabFcVxpcl9qNomgAgjtg48fb79KTJ4VzcMTWtCvLd2dmK0EuHKWZiPdpOy_RbvRbONU5EYuSu6mn9qqLvZy8SZ6hQ5sSe3M6lxjuHMDdKUcLJMaB4yjAesoim9478DZhNkxR83KJ7vRA6KJh1iVvY3cpkd7eLueniZrTJDWlU1HsTMa9V8-DZD8GURT1AsEsAEvYSCw4MF4AQBiAXb7NrUUaAGLoAHuZOMoAGoB9XJG6gH2baxAqgHpr4bqAeOzhuoB5PYG6gH8OAbqAfulrECqAf-nrECqAevvrECqAeaBqgH89EbqAeW2BuoB6qbsQKoB-C9sQKoB_-esQKoB9-fsQKoB8qpsQKoB-ulsQKoB-qxsQKoB5m1sQKoB763sQKoB_jCsQKoB_vCsQLYBwDSCCcIgGEQARidATICigI6C4BAgMCAgICgqIACSL39wTpYjN-Pope2iwOxCU2OB5nz65UKgAoDmAsByAsBgAwB2gwQCgoQ4Kza0aLckKMSEgIBA6oNAkFVyA0B4g0TCNqSkKKXtosDFVSCrAIdDBMrn-oNEwjAqpKil7aLAxVUgqwCHQwTK5_YEwzQFQGYFgH4FgGAFwGyFwIYAboXAjgBshgJEgKxXxguIgEA0BgB&#038;ae=1&#038;ase=2&#038;gclid=EAIaIQobChMI0u2Sope2iwMVVIKsAh0MEyufEAEYASAAEgI7VfD_BwE&#038;num=1&#038;cid=CAQSPACjtLzMHxMoKhlHw8DPXM2FcdwmfODJ6pOWzmpdKCohpk_kgwZFbaCeoBIVxdlFkg-VQ1eQvC7YSofvpBgB&#038;sig=AOD64_0egsY2vp1KwiBEiX8tBeB1AsaaFA&#038;client=ca-pub-8350239217297787&#038;rf=4&#038;nb=0&#038;adurl=https%3A%2F%2Fdisneyplus.com" target="_blank" 
               style="display:inline-block; width:300px; height:250px;">
              <img loading="lazy" decoding="async" src="https://majormirror.com/wp-content/plugins/google-ads-manager/media/ad_67a8752fc0b26.jpg?rnd=6980a6eed58bb" alt="Advertisement" width="300" height="250" 
                   style="border:0; display:block;" />
            </a>
          </div>
          
          <script id="googleActiveViewDisplayScript3" 
                  src="https://pagead2.googlesyndication.com/pagead/managed/js/activeview/current/ufs_web_display.js">
          </script>
          
          <style>
            #google_ads_iframe_/1234567/Ad_Unit_69356__container__ {
              background: transparent;
            }
            #google_ads_iframe_/1234567/Ad_Unit_69356 {
              display: block;
            }
          </style>
          
          <div style="width:0; height:0; overflow:hidden;">
            <img loading="lazy" decoding="async" src="https://securepubads.g.doubleclick.net/pcs/view?xai=ImpressionPixel69356"
                 width="1" height="1" style="border:0; display:none;" alt="" />
          </div>
          
          <!-- Inline styles for ad icons -->
          <style>
            .top-right-icons-3 {
              position: absolute;
              top: 0;
              right: 0;
              display: flex;
              align-items: flex-start;
              gap: 0;
              z-index: 100;
            }
            .top-right-icons-3 a,
            .top-right-icons-3 img {
              margin: 0;
              padding: 0;
              border: none;
              display: block;
            }
            #privacy_icon_3 img {
              width: 19px;
              height: 15px;
            }
            #close_button_3 {
              width: 15px;
              height: 15px;
              cursor: pointer;
            }
          </style>
          
          <!-- Ad icons container -->
          <div class="top-right-icons-3">
            <a id="privacy_icon_3" class="privacy_out" target="_blank" 
               href="https://privacy.as.criteo.com/adchoices?cppv=3&amp;cpp=SKY4IyI2W_sYaScStDts3SL3MGBBgClvIM9QtYdpfMbWKHduihNiZ7Jj2oXXXfnXVjso9RGbqvgN7hQOhzvm9cK4XG4THcOEOjQ9krfJPwPr058Uq6IYB9TGoOqg1TqbfRMpEWO5XJdXwfqJdTa5xj7uY1M">
              <img decoding="async" src="https://static.criteo.net/flash/icon/privacy_small.svg" alt="Privacy">
            </a>
            <img decoding="async" id="close_button_3" 
                 src="https://static.criteo.net/flash/icon/close_button.svg" 
                 alt="Close">
          </div>
        </div>
        <!-- End Ad snippet -->
      </div>
    </div>
  </section>

  <!-- Editor's Picks Section -->
  <section class="section bg-gray-50">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Editor's Picks & Hidden Gems</h2>
        <p class="section-subtitle">Underrated stories and fresh perspectives you won't find anywhere else.</p>
      </div>

      <div class="space-y-4">
        <a href="story.html?id=different-1" class="story-card-horizontal">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1763404555391-b88d39d1f91e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="The Mystery Pianist">
          </div>
          <div class="story-card-content">
            <span class="story-category">Culture</span>
            <h3 class="story-title">The Mystery Pianist Playing Public Pianos Across America</h3>
            <p class="story-excerpt">A virtuoso has been appearing at public pianos in cities nationwide, playing concerts, then vanishing.</p>
            <div class="story-meta">
              <span>Jonathan Price</span>
              <span>Feb 2, 2026</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=different-2" class="story-card-horizontal">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1757609907561-e078666da455?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Couple Lives Debt-Free by Bartering">
          </div>
          <div class="story-card-content">
            <span class="story-category">Lifestyle</span>
            <h3 class="story-title">This Couple Lives Completely Debt-Free by Bartering Everything</h3>
            <p class="story-excerpt">They haven't used money in 18 months—trading skills and goods for everything they need.</p>
            <div class="story-meta">
              <span>Paul Evans</span>
              <span>Feb 1, 2026</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=different-3" class="story-card-horizontal">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1653087775166-78eea12a8a67?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Secret Society of Urban Beekeepers">
          </div>
          <div class="story-card-content">
            <span class="story-category">Real Stories</span>
            <h3 class="story-title">The Secret Society of Urban Beekeepers Operating in Major Cities</h3>
            <p class="story-excerpt">Guerrilla beekeepers are installing hives on rooftops and vacant lots to save pollinators.</p>
            <div class="story-meta">
              <span>Elizabeth Moore</span>
              <span>Jan 31, 2026</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=different-4" class="story-card-horizontal">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1758523668811-fb15814e8166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Doom Spending Trend">
          </div>
          <div class="story-card-content">
            <span class="story-category">Trending</span>
            <h3 class="story-title">Why Everyone Is Suddenly Obsessed with 'Doom Spending'</h3>
            <p class="story-excerpt">Economists are tracking a worrying trend: people spending recklessly because they believe the future is hopeless.</p>
            <div class="story-meta">
              <span>Robert Chang</span>
              <span>Jan 30, 2026</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=different-5" class="story-card-horizontal">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1697026993856-261121bb5025?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="Underground Railroad for Library Books">
          </div>
          <div class="story-card-content">
            <span class="story-category">Culture</span>
            <h3 class="story-title">The Underground Railroad for Library Books: Smuggling Stories Across State Lines</h3>
            <p class="story-excerpt">Volunteer networks are secretly moving banned books across state borders.</p>
            <div class="story-meta">
              <span>Patricia Wilson</span>
              <span>Jan 29, 2026</span>
            </div>
          </div>
        </a>

        <a href="story.html?id=different-6" class="story-card-horizontal">
          <div class="story-card-image">
            <img src="https://images.unsplash.com/photo-1758941192772-6737563a4386?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080" alt="24/7 Silence Retreats">
          </div>
          <div class="story-card-content">
            <span class="story-category">Lifestyle</span>
            <h3 class="story-title">Meet the Americans Living in 24/7 Silence Retreats</h3>
            <p class="story-excerpt">A growing movement of people are spending months in complete silence, and they say it's life-changing.</p>
            <div class="story-meta">
              <span>Carmen Rodriguez</span>
              <span>Jan 28, 2026</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="cta-content">
      <h2 class="cta-title">Never Miss a Story</h2>
      <p class="cta-subtitle">Subscribe to our newsletter and get daily trending stories delivered to your inbox.</p>
      <form class="cta-form">
        <input type="email" placeholder="Enter your email" required>
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-grid">
        <div>
          <h3>TaleDaily</h3>
          <p>Your daily source for trending stories, real-life experiences, and meaningful narratives from across the United States.</p>
          <div class="social-links">
            <a href="#" aria-label="Facebook">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
              </svg>
            </a>
            <a href="#" aria-label="Twitter">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>
              </svg>
            </a>
            <a href="#" aria-label="Instagram">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
              </svg>
            </a>
            <a href="#" aria-label="LinkedIn">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>
              </svg>
            </a>
          </div>
        </div>

        <div>
          <h4>Quick Links</h4>
          <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="stories.html">All Stories</a></li>
            <li><a href="contact.html">Contact</a></li>
          </ul>
        </div>

        <div>
          <h4>Legal</h4>
          <ul>
            <li><a href="terms.html">Terms & Conditions</a></li>
            <li><a href="privacy.html">Privacy Policy</a></li>
          </ul>
          <div style="margin-top: 1.5rem;">
            <h4>Newsletter</h4>
            <form class="newsletter-form">
              <input type="email" placeholder="Your email" required>
              <button type="submit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; <script>document.write(new Date().getFullYear())</script> TaleDaily.site. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="js/data.js"></script>
  <script src="js/carousel.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
