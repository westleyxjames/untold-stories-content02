// TaleDaily - Stories Data

const heroStories = [
  {
    id: "hero-1",
    title: "The Teacher Who Changed 10,000 Lives Through Free Coding Classes",
    excerpt: "A retired software engineer in Texas transforms underserved communities by teaching coding skills completely free of charge.",
    content: "In a small community center in Austin, Texas, something remarkable happens every Saturday morning. Over 100 students of all ages gather to learn coding, web development, and software engineering—completely free. The mastermind behind this initiative is Robert Chen, a 58-year-old retired software engineer who spent 30 years at major tech companies. After retiring early, Robert realized that the tech industry's diversity problem stemmed from lack of access to education. He started with just 5 students in 2018. Today, his program has taught over 10,000 people, with many going on to secure six-figure tech jobs. His story is inspiring communities nationwide to rethink how we approach tech education.",
    category: "Real Stories",
    image: "https://images.unsplash.com/photo-1719159381916-062fa9f435a6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Sarah Mitchell",
    date: "2026-02-02",
    trending: true
  },
  {
    id: "hero-2",
    title: "Why Millions of Americans Are Embracing the 'Slow Morning' Movement",
    excerpt: "The latest wellness trend sweeping the nation involves waking up earlier—but doing absolutely nothing productive.",
    content: "In a culture obsessed with productivity, a counter-movement is gaining momentum. The 'Slow Morning' movement encourages people to wake up 1-2 hours earlier than necessary and spend that time doing nothing productive—no emails, no news, no social media. Just sitting with coffee, journaling, or staring out the window. Psychologists say this practice reduces anxiety and increases creativity. What started as a niche wellness practice in Portland has exploded into a nationwide phenomenon, with dedicated social media groups, meetups, and even corporate programs. Companies like Salesforce and Patagonia now offer 'slow start' hours for employees.",
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1758941192772-6737563a4386?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Michael Torres",
    date: "2026-02-01",
    trending: true
  },
  {
    id: "hero-3",
    title: "The Mysterious Town Where Everyone Speaks in Rhyme Every Tuesday",
    excerpt: "Population 3,000. Every Tuesday, the entire town communicates only in rhyming couplets. Visitors are baffled.",
    content: "Willowbrook, Vermont might look like any other New England town—until Tuesday arrives. That's when the entire population of 3,000 residents switches to speaking exclusively in rhyming couplets. 'Good morning, Sue, how are you?' becomes 'Morning bright, hope you're feeling light!' This quirky tradition started in 1952 as a elementary school project and somehow stuck. Now it's the town's biggest claim to fame, attracting linguists, poets, and curious tourists from around the world. The town even has 'rhyme assistants' who help visitors participate. Local businesses have embraced it—the coffee shop offers the 'Rhyme Time Latte' and the bookstore hosts 'Verse Thursday' readings.",
    category: "Culture",
    image: "https://images.unsplash.com/photo-1766874161249-9df2743a2bbe?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Emily Rodriguez",
    date: "2026-01-31",
    trending: true
  },
  {
    id: "hero-4",
    title: "This 19-Year-Old Turned His Grandmother's Recipe Into a $50M Business",
    excerpt: "College dropout Jake Morrison built an empire from his grandmother's secret sauce—literally.",
    content: "Jake Morrison was 19 and flunking out of college when his grandmother shared her 60-year-old hot sauce recipe. He started making small batches in his dorm room and selling them at local farmers markets. The sauce—a unique blend of Carolina Reaper peppers, honey, and a secret ingredient his grandmother made him promise never to reveal—became an instant hit. Within six months, he was producing 1,000 bottles a week. Today, 'Gram's Fire' is sold in over 5,000 stores nationwide, has celebrity endorsements from Guy Fieri and Snoop Dogg, and is valued at $50 million. Jake credits his grandmother, who passed away last year, as his co-founder and inspiration.",
    category: "Trending",
    image: "https://images.unsplash.com/photo-1697026993856-261121bb5025?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "David Park",
    date: "2026-01-30",
    trending: true
  },
  {
    id: "hero-5",
    title: "The Secret Underground Library Where Banned Books Find New Life",
    excerpt: "In response to rising book bans, activists have created a clandestine library system operating in 47 states.",
    content: "They meet in church basements, community centers, and private homes. They use encrypted messaging apps and hand-drawn maps. They're not planning anything illegal—they're just sharing books. As book bans have surged across America, a grassroots movement has emerged to ensure banned books remain accessible. The Underground Reader Network, as they call themselves, has chapters in 47 states and has circulated over 100,000 banned books in the past year. Volunteers collect challenged books, catalog them, and create lending libraries in communities where access has been restricted. The movement includes teachers, librarians, parents, and teenagers who believe everyone deserves access to diverse stories and perspectives.",
    category: "Culture",
    image: "https://images.unsplash.com/photo-1739830889325-54b156f92c58?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Jennifer Walsh",
    date: "2026-01-29",
    trending: true
  }
];

const featuredStories = [
  {
    id: "featured-1",
    title: "Why Gen Z Is Ditching Smartphones for Flip Phones",
    excerpt: "The newest trend among young Americans? Going back to 'dumb phones' to reclaim their attention and mental health.",
    content: "In an ironic twist, the generation that grew up with smartphones is leading a movement away from them. Across college campuses and young professional circles, there's a growing trend of switching to basic flip phones or so-called 'dumb phones' that only make calls and send texts. The motivation? Digital wellness and reclaiming attention. Users report better sleep, reduced anxiety, and more meaningful in-person connections. 'I realized I was spending 6 hours a day on my iPhone,' says 23-year-old Maya Patel from Chicago. 'Now I use a flip phone during the week and only use my smartphone on weekends.' Tech companies are taking notice—Nokia and other brands are releasing updated flip phones marketed specifically to the digitally exhausted.",
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1748636879951-f4a4a7a2b794?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Alex Thompson",
    date: "2026-02-02"
  },
  {
    id: "featured-2",
    title: "The Couple Who Bought a Ghost Town and Made It a Thriving Community",
    excerpt: "They purchased an abandoned mining town for $1.4 million. Now 200 people call it home.",
    content: "When Brent and Sarah Underwood bought Cerro Gordo, a ghost town in California's mountains, people thought they were crazy. The abandoned mining town hadn't had permanent residents since the 1950s. But the couple had a vision: create a sustainable, off-grid community for remote workers and artists. They restored 22 buildings, installed solar panels and Starlink internet, and offered affordable housing. Word spread on social media, and applications poured in. Today, Cerro Gordo is home to 200 residents including software developers, writers, artists, and families. It has a community center, organic farm, and school. The experiment has been so successful that the couple is consulting with other ghost town owners across the American West.",
    category: "Real Stories",
    image: "https://images.unsplash.com/photo-1708667018464-db030d6b7d19?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Marcus Johnson",
    date: "2026-02-01"
  },
  {
    id: "featured-3",
    title: "Inside the Booming Business of Professional Cuddling",
    excerpt: "Certified cuddlers are charging $80/hour for platonic touch. And business is booming.",
    content: "In an increasingly isolated society, professional cuddling has emerged as a legitimate wellness service. Certified cuddlers—who undergo training in boundaries, consent, and therapeutic touch—charge $60-$120 per hour for non-sexual, platonic cuddling sessions. The industry has exploded since 2020, with professional cuddling services now available in every major US city. Clients range from lonely seniors to stressed executives to people recovering from trauma. 'Touch deprivation is a real public health issue,' explains Dr. Tiffany Field, director of the Touch Research Institute. Sessions typically involve lying together, holding hands, or gentle back rubs while clients talk about their lives. The practice is regulated, with strict ethical guidelines and background checks.",
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1761441734637-8d82863f869b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Samantha Lee",
    date: "2026-01-31"
  },
  {
    id: "featured-4",
    title: "The High School Dropout Who Became America's Top Truffle Hunter",
    excerpt: "At 24, he's making $300,000 a year finding rare mushrooms in the Oregon wilderness.",
    content: "Tyler Dennison dropped out of high school at 16 and spent years drifting between odd jobs. Then he discovered truffle hunting. Oregon's forests contain some of the world's most valuable truffles, but finding them requires skill, trained dogs, and intimate knowledge of the ecosystem. Tyler spent two years learning from an elderly truffle hunter before going solo. Now 24, he's one of the most successful truffle hunters on the West Coast, earning $300,000 annually selling to high-end restaurants in Portland, Seattle, and San Francisco. His black truffles sell for $800 per pound. He employs three people and trains rescue dogs as truffle hunters. 'I found my purpose in the forest,' Tyler says. 'No college degree required.'",
    category: "Real Stories",
    image: "https://images.unsplash.com/photo-1663608634752-759c82eda095?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Rachel Green",
    date: "2026-01-30"
  },
  {
    id: "featured-5",
    title: "Why Americans Are Hosting 'Dinner Party for Strangers' Events",
    excerpt: "A new social movement is fighting loneliness one meal at a time.",
    content: "The 'Strangers at My Table' movement started in Brooklyn and has spread to 150 cities across America. The concept is simple: host a dinner party where every guest must be someone you've never met before. Hosts post their event on the platform, list the menu and any dietary restrictions, and strangers sign up. The rules are strict: no phones, no talk of work or politics for the first 30 minutes, and everyone helps with dishes. The results have been remarkable. People report making genuine friendships, finding business partners, and even romantic connections. In an era of digital isolation, these dinners provide something increasingly rare: authentic human connection with no agenda.",
    category: "Culture",
    image: "https://images.unsplash.com/photo-1640687997745-11fd29b470a5?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Omar Hassan",
    date: "2026-01-29"
  },
  {
    id: "featured-6",
    title: "The Mystery of the Neighborhood Where No One Gets Sick",
    excerpt: "Scientists are studying a California community with inexplicably low disease rates.",
    content: "Rossmoor, a planned community of 12,000 residents in California, has baffled epidemiologists for years. Its residents have dramatically lower rates of heart disease, cancer, diabetes, and even common colds compared to surrounding areas and national averages. Initially dismissed as statistical anomaly, multiple studies have confirmed the pattern. Researchers are investigating everything from the community's water source (a protected aquifer) to its unusual amount of green space to the strong social bonds among residents. Some scientists believe it could be a combination of factors that creates what they call a 'health fortress effect.' Pharmaceutical companies and urban planners are watching closely, hoping to identify replicable elements.",
    category: "Trending",
    image: "https://images.unsplash.com/photo-1759716705272-8d1697eccf7a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Dr. Linda Chen",
    date: "2026-01-28"
  },
  {
    id: "featured-7",
    title: "This Woman Turned Her Fired Experience Into a $10M Career Coaching Empire",
    excerpt: "After being fired at 43, Cheryl Davis built the country's most successful career pivot program.",
    content: "When Cheryl Davis was fired from her marketing executive position at 43, she spiraled into depression. She had two teenagers, a mortgage, and suddenly no income. Instead of sending out resumes, she started documenting her job search journey on LinkedIn—the rejections, the ageism, the desperation. Her raw honesty resonated. Within weeks, thousands of people were following her story and asking for advice. She started offering free coaching calls, then group workshops, then developed a full program for career pivoting. Today, 'The Pivot Method' has helped 50,000 people successfully change careers, with a particular focus on workers over 40. Her company is valued at $10 million and she's been featured on Good Morning America.",
    category: "Real Stories",
    image: "https://images.unsplash.com/photo-1758599543113-3de73604e916?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Kevin Martinez",
    date: "2026-01-27"
  }
];

const mixedDoseStories = [
  {
    id: "mixed-1",
    title: "The Viral 'Silent Walking' Trend: No Podcasts, No Music, Just Thoughts",
    excerpt: "Millions are discovering the lost art of walking without any audio stimulation.",
    content: "TikTok's latest wellness trend has people doing something radical: walking in complete silence. No podcasts, no music, no phone calls—just the sound of footsteps and thoughts. The 'silent walking' trend started when wellness creator Arielle Lorre shared her experience of walking without headphones for the first time in years. Her video went viral with 5 million views, and suddenly everyone was trying it. Psychologists say the practice helps reduce overstimulation, improves mindfulness, and allows for better processing of emotions and ideas. Some users report having creative breakthroughs or emotional releases during silent walks. It's a refreshing counter-movement in our constantly-connected culture.",
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1622069118219-a25abb10267e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Bethany Cole",
    date: "2026-02-02"
  },
  {
    id: "mixed-2",
    title: "The Man Who Lives in 7 Different Cities Every Year",
    excerpt: "Meet the ultimate 'anywhere worker' who has perfected the art of perpetual travel.",
    content: "Jason Wu owns nothing except what fits in two suitcases. For the past three years, he's lived in a different city every 6-8 weeks, maintaining his six-figure tech job remotely. He's perfected the art of 'slow travel'—staying long enough to feel like a local but moving before wanderlust hits. He's lived in 42 cities across the US, from Portland to Miami to Nashville to Austin. His rent averages $2,000/month for fully-furnished apartments, often cheaper than having a permanent home. 'I've made friends in every city,' Jason explains. 'I have a distributed life instead of a centralized one.' His lifestyle has inspired thousands to reconsider what 'home' means in the remote work era.",
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1592151450113-bdf5982da169?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Nicole Foster",
    date: "2026-02-01"
  },
  {
    id: "mixed-3",
    title: "Why Librarians Are Suddenly America's Most In-Demand Professionals",
    excerpt: "Library science graduates are getting job offers before graduation, with signing bonuses.",
    content: "Something unexpected is happening in the job market: librarians are in hot demand. Library science programs report that graduates are receiving multiple job offers before completing their degrees, often with signing bonuses of $5,000-$10,000. What changed? Public libraries have evolved into community hubs offering services far beyond books—technology training, social services coordination, maker spaces, and mental health resources. Additionally, the fight against misinformation has elevated librarians' expertise in information literacy. Many libraries now employ 'community librarians' who partner with social workers and health professionals. Starting salaries have jumped 25% in two years. 'We're finally being recognized as essential community infrastructure,' says American Library Association president Maria Gonzalez.",
    category: "Trending",
    image: "https://images.unsplash.com/photo-1674653760708-f521366e5cde?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Tom Richardson",
    date: "2026-01-31"
  },
  {
    id: "mixed-4",
    title: "The Neighbor Who Leaves Mystery Gifts: A Small Town's Delightful Secret",
    excerpt: "For 3 years, someone in Mapleton has been leaving anonymous, personalized gifts on doorsteps.",
    content: "Every few weeks for the past three years, residents of Mapleton, Iowa wake up to find mysterious gifts on their doorsteps. Not random gifts—deeply personalized ones. A struggling single mom found $200 in groceries. An elderly widower received a handmade photo album of his late wife. A teenager got art supplies after mentioning on Instagram she couldn't afford them. The gifts are always wrapped beautifully with a note signed 'Your Neighbor.' The entire town of 8,000 has speculated about the identity of their secret benefactor. Multiple people have organized stakeouts, all unsuccessful. The story has gone viral on social media, inspiring copycat movements in other small towns. Mapleton's mayor has declared they'll never actively try to unmask the giver—some mysteries are better left unsolved.",
    category: "Real Stories",
    image: "https://images.unsplash.com/photo-1671393759133-781c76bb8f3e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Ashley Brooks",
    date: "2026-01-30"
  },
  {
    id: "mixed-5",
    title: "Inside America's Growing 'Sober Curious' Bar Scene",
    excerpt: "Non-alcoholic bars are opening in every major city, serving $15 mocktails to packed crowds.",
    content: "On a Saturday night in Austin, there's a line around the block for Clarity—a bar that doesn't serve any alcohol. Inside, hundreds of people sip elaborate mocktails with names like 'Mindful Mule' and 'Zero-Proof Negroni,' priced at $12-$18 each. Welcome to the sober-curious movement's newest frontier: dedicated non-alcoholic bars and clubs. These venues offer everything traditional bars do—music, socializing, late hours—minus the alcohol and hangovers. The trend exploded after Gen Z began drinking significantly less than previous generations. Major cities now have multiple sober bars, and investors are taking notice. Athletic Brewing Company, which makes non-alcoholic beer, is valued at over $800 million. 'It's not about being anti-alcohol,' explains Clarity owner Jasmine Lee. 'It's about having options.'",
    category: "Culture",
    image: "https://images.unsplash.com/photo-1758673142162-27000a0fc910?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Chris Anderson",
    date: "2026-01-29"
  },
  {
    id: "mixed-6",
    title: "The Grandma Who Became a Gaming Streamer at 79",
    excerpt: "Shirley Curry has 1.2 million YouTube subscribers watching her play Skyrim.",
    content: "At 79, Shirley Curry is one of gaming's most beloved personalities. The Virginia grandmother started her YouTube channel at 76, posting videos of herself playing The Elder Scrolls V: Skyrim. Her calm, grandmotherly commentary and genuine enthusiasm for gaming resonated with millions. She now has 1.2 million subscribers and partnerships with gaming companies. Bethesda, the game's developer, even created an NPC (non-player character) in her honor for their next game. Shirley streams regularly, interacts with fans, and has become an ambassador for older gamers. 'Age is just a number,' she says. 'Anyone can enjoy gaming.' Her success has inspired dozens of other senior gamers to start channels, creating a vibrant community of older content creators.",
    category: "Trending",
    image: "https://images.unsplash.com/photo-1615887499556-1799b3022d1a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Daniel Kim",
    date: "2026-01-28"
  },
  {
    id: "mixed-7",
    title: "The Town That Banned Smartphones in Public Places",
    excerpt: "Residents of Greenvale voted to restrict phone use in restaurants, stores, and parks.",
    content: "In a controversial 58-42% vote, the small town of Greenvale, Colorado has banned smartphone use in public spaces including restaurants, retail stores, parks, and the town square. Violators receive a warning, then fines starting at $25. The law has divided the community of 6,000 residents. Supporters say it's restored conversation, community connection, and civility. Opponents call it government overreach. Visitors must surrender their phones at participating businesses or keep them in their pockets. Early results are mixed—some businesses report better customer interactions and longer visits, while others have seen revenue drop as people avoid the town. Legal challenges are pending, but neighboring towns are watching closely, considering similar measures.",
    category: "Culture",
    image: "https://images.unsplash.com/photo-1569698250466-1989f5b43e97?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Stephanie White",
    date: "2026-01-27"
  },
  {
    id: "mixed-8",
    title: "Why Thousands Are Abandoning Gyms for 'Stone Lifting' Workouts",
    excerpt: "Ancient strength training using rocks and stones is making a surprising comeback.",
    content: "Forget barbells and dumbbells—a growing fitness movement is going back to basics with rocks and stones. 'Stone lifting,' inspired by ancient Scottish and Icelandic training traditions, involves lifting increasingly heavy stones in natural settings. The movement combines strength training with outdoor connection and functional fitness. Stone lifting gyms (really just parks with curated stone collections) have opened in 20 states. The practice builds raw strength differently than standard weights because stones are irregular and shift unpredictably. Athletes report better core strength and mental benefits from training outdoors. Social media is filled with videos of people progressively lifting heavier stones, some weighing over 400 pounds. Equipment costs? Zero dollars—though some specialty fitness stores now sell artificial stone lifting balls for $300+.",
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1758274526108-49b7e3fc05aa?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Maria Sanchez",
    date: "2026-01-26"
  }
];

const differentStories = [
  {
    id: "different-1",
    title: "The Mystery Pianist Playing Public Pianos Across America",
    excerpt: "A virtuoso has been appearing at public pianos in cities nationwide, playing concerts, then vanishing.",
    content: "For six months, a mysterious pianist has been appearing at public pianos in cities across America—train stations, airports, parks, shopping malls. They arrive, play stunning 20-30 minute concerts of classical and contemporary pieces, then disappear before anyone can ask questions. Videos have been posted from Seattle, Denver, Chicago, Atlanta, and 15 other cities. Music experts analyzing the performances believe it's the same person—a highly trained classical pianist with conservatory-level technique. The pianist always wears a baseball cap and mask, never speaks, and never accepts money or recognition. Reddit's r/mysterypianist has 200,000 members trying to identify them. Music schools, talent agencies, and concert halls are all desperate to find the mystery performer.",
    category: "Culture",
    image: "https://images.unsplash.com/photo-1763404555391-b88d39d1f91e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Jonathan Price",
    date: "2026-02-02"
  },
  {
    id: "different-2",
    title: "This Couple Lives Completely Debt-Free by Bartering Everything",
    excerpt: "They haven't used money in 18 months—trading skills and goods for everything they need.",
    content: "Mark and Kelly Harrison made a radical decision 18 months ago: stop using money. The couple, both skilled tradespeople, now obtain everything through bartering. Mark repairs cars and does carpentry; Kelly is a graphic designer and massage therapist. They trade their services for rent (they maintain their landlord's properties), food (they work at a farm), utilities (they maintain the solar panels), and everything else. They're part of a growing 'barter economy' movement of hundreds of Americans experimenting with money-free or money-minimal living. They use apps like BarterQuest and local trading groups to coordinate exchanges. 'The first month was hard,' Kelly admits. 'But now we have a whole network. We're healthier, less stressed, and feel more connected to our community.'",
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1757609907561-e078666da455?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Paul Evans",
    date: "2026-02-01"
  },
  {
    id: "different-3",
    title: "The Secret Society of Urban Beekeepers Operating in Major Cities",
    excerpt: "Guerrilla beekeepers are installing hives on rooftops and vacant lots to save pollinators.",
    content: "In cities across America, a clandestine network of beekeepers is operating in the shadows—often without permits or permission. These 'guerrilla beekeepers' install hives on abandoned rooftops, vacant lots, and even highway medians to combat declining bee populations. The movement started in Detroit and has spread to Los Angeles, New York, Philadelphia, and 30 other cities. Members use encrypted apps to share locations and best practices. While technically illegal in many jurisdictions, the movement has earned quiet support from urban agriculture advocates and environmentalists. The hives not only help bee populations but also pollinate urban gardens and produce honey. Some cities are now creating amnesty programs and legal frameworks for urban beekeeping, recognizing its ecological value.",
    category: "Real Stories",
    image: "https://images.unsplash.com/photo-1653087775166-78eea12a8a67?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Elizabeth Moore",
    date: "2026-01-31"
  },
  {
    id: "different-4",
    title: "Why Everyone Is Suddenly Obsessed with 'Doom Spending'",
    excerpt: "Economists are tracking a worrying trend: people spending recklessly because they believe the future is hopeless.",
    content: "'If the world is ending, I might as well enjoy it'—this philosophy is driving a concerning economic trend called 'doom spending.' Particularly prevalent among Millennials and Gen Z, doom spending involves making irresponsible purchases based on the belief that long-term financial planning is pointless given climate change, economic instability, and social upheaval. Credit card debt among 25-40 year-olds has spiked 34% in two years. Luxury vacations, designer items, and experiences are preferred over saving or investing. Psychologists identify doom spending as a maladaptive coping mechanism for existential anxiety. Financial advisors are developing new counseling approaches that acknowledge clients' anxieties while encouraging healthier financial behaviors. The trend has implications for everything from retirement planning to the housing market.",
    category: "Trending",
    image: "https://images.unsplash.com/photo-1758523668811-fb15814e8166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Robert Chang",
    date: "2026-01-30"
  },
  {
    id: "different-5",
    title: "The Underground Railroad for Library Books: Smuggling Stories Across State Lines",
    excerpt: "Volunteer networks are secretly moving banned books across state borders.",
    content: "It sounds like something from a dystopian novel, but it's happening now: networks of volunteers are smuggling books across state lines. As certain states have implemented sweeping book bans, neighboring states' residents have organized to ensure those books remain accessible. The networks operate like underground railroads—books are donated, cataloged, transported across state lines, and distributed through hidden lending libraries. Participants use code words, secure drop-off points, and careful vetting to avoid detection. The movement has spread to 30 states, with some networks moving thousands of books monthly. Civil liberties advocates support the movement, while legal experts debate the constitutionality of interstate book restrictions. What's certain: ordinary citizens are taking extraordinary measures to protect literary freedom.",
    category: "Culture",
    image: "https://images.unsplash.com/photo-1697026993856-261121bb5025?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Patricia Wilson",
    date: "2026-01-29"
  },
  {
    id: "different-6",
    title: "Meet the Americans Living in 24/7 Silence Retreats",
    excerpt: "A growing movement of people are spending months in complete silence, and they say it's life-changing.",
    content: "At the Silent Springs retreat center in Northern California, 40 people have taken vows of complete silence for periods ranging from 30 days to 6 months. They communicate only through written notes, hand signals, or not at all. The practice, rooted in Buddhist meditation traditions, has been adopted by stressed-out Americans seeking radical disconnection. Participants report profound psychological shifts: reduced anxiety, heightened sensory awareness, and clarity about life priorities. Many emerge from silence retreats making major life changes—quitting jobs, ending relationships, or moving across the country. The trend has spawned dozens of silence retreat centers nationwide, with some booked solid a year in advance. Psychologists are studying the phenomenon, particularly its effects on mental health and decision-making. For participants, the experience is often described as 'life before silence' and 'life after.'",
    category: "Lifestyle",
    image: "https://images.unsplash.com/photo-1758941192772-6737563a4386?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080",
    author: "Carmen Rodriguez",
    date: "2026-01-28"
  }
];

// Combine all stories for the All Stories page
const allStories = [...heroStories, ...featuredStories, ...mixedDoseStories, ...differentStories];
