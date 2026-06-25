-- Sample Data for Global News Portal CMS
-- Run this SQL to populate your database with demo content

INSERT INTO posts (title, content, category, created_at) VALUES
(
    'Champions League Final: Real Madrid vs Barcelona - Epic Showdown',
    'In a thrilling Champions League final that will be remembered for years to come, Real Madrid faced off against Barcelona in a match that exceeded all expectations. The game started with both teams showing exceptional form, but it was Real Madrid who took an early lead with a stunning goal from their star striker.\n\nThe first half saw intense midfield battles, with both teams creating numerous scoring opportunities. Barcelona equalized before halftime with a beautiful team goal that showcased their trademark passing style.\n\nThe second half was nothing short of spectacular, with both goalkeepers making incredible saves. In the 78th minute, Real Madrid scored what would prove to be the winning goal, sending their fans into delirium.\n\nThe final score: Real Madrid 2-1 Barcelona. The victory marks Real Madrid seventh Champions League title and cements their legacy as one of the greatest clubs in European football history.',
    'sport',
    NOW() - INTERVAL 1 HOUR
),
(
    'NBA Playoffs: Lakers vs Warriors - Game 7 Thriller',
    'The NBA playoffs delivered another unforgettable moment as the Lakers and Warriors clashed in a decisive Game 7 that kept fans on the edge of their seats until the final buzzer.\n\nStephen Curry led the Warriors with 35 points, including 6 three-pointers, while LeBron James responded with a triple-double of 32 points, 12 rebounds, and 10 assists. The game was tied multiple times in the final quarter, with both teams trading leads.\n\nWith 12 seconds remaining and the Lakers up by one, Curry attempted a game-winning three-pointer that rimmed out, securing the victory for Los Angeles. The Lakers will advance to the Western Conference Finals where they will face the Denver Nuggets.\n\nThis game will be remembered as one of the most intense rivalries in NBA playoff history, showcasing why these two franchises have defined an era of basketball excellence.',
    'sport',
    NOW() - INTERVAL 3 HOUR
),
(
    'Premier League: Manchester City Clinch Title with Dramatic Win',
    'Manchester City have secured their fourth Premier League title in five seasons after a dramatic 3-2 victory over Chelsea at the Etihad Stadium. The win, combined with results elsewhere, mathematically confirmed their status as champions.\n\nErling Haaland was the hero once again, scoring twice to take his season tally to 35 goals. Phil Foden added the third with a stunning long-range effort in the 67th minute. Chelsea fought back valiantly with goals from Palmer and Jackson, but City held on for a famous victory.\n\nPep Guardiola heaped praise on his players, calling it one of the most difficult title races he has ever been involved in. The team celebrated with their fans in front of a packed stadium, with confetti raining down as the final whistle blew.\n\nWith the title secured, City can now focus on their upcoming FA Cup final and Champions League semifinal.',
    'sport',
    NOW() - INTERVAL 6 HOUR
),
(
    'French Open: Djokovic vs Nadal - Historic Quarterfinal',
    'The French Open delivered a quarterfinal for the ages as Novak Djokovic and Rafael Nadal faced off in what could potentially be their last meeting at Roland Garros. The match lasted over 4 hours and featured incredible tennis from both legends.\n\nNadal, the King of Clay, started strongly and took the first set 6-4. But Djokovic adjusted his tactics and came roaring back to win the next two sets in tiebreaks, displaying his trademark defensive mastery.\n\nThe fourth set went to Nadal in another tiebreak, setting up a decisive fifth. In an emotionally charged final set, Djokovic broke Nadal serve in the ninth game and served for the match. Though Nadal saved three match points, Djokovic finally converted on the fourth to win 3-6, 7-6, 7-6, 6-7, 10-8.\n\nThe match ended with both players embracing at the net, with Djokovic paying tribute to Nadal: He is the greatest clay-court player ever and it was an honor to play him.',
    'sport',
    NOW() - INTERVAL 12 HOUR
),
(
    'New Marvel Movie Breaks Opening Weekend Records',
    'The latest installment in the Marvel Cinematic Universe has shattered box office records with an estimated $350 million opening weekend worldwide. Critics and fans alike are praising the film as one of the best superhero movies ever made.\n\nThe film brings together fan-favorite characters from across the MCU in a epic adventure that has been years in the making. Director Ryan Coogler has delivered a superhero film that balances spectacular action with deep emotional storytelling.\n\nFans took to social media to share their reactions, with many calling it a perfect blend of humor, heart, and excitement. The post-credits scene has sparked countless theories about the future of the franchise.\n\nWith such a successful debut, industry analysts predict the film will gross over $1 billion globally, making it one of the highest-grossing films of all time.',
    'entertainment',
    NOW() - INTERVAL 2 HOUR
),
(
    'The Weeknd Releases Highly Anticipated Album',
    'Abel Tesfaye, known professionally as The Weeknd, has released his fifth studio album to critical acclaim. The album, which features 18 tracks including collaborations with some of the biggest names in music, has already broken streaming records on multiple platforms.\n\nFans had been eagerly awaiting new music from the R&B superstar since his 2020 album After Hours. The new release does not disappoint, showcasing The Weeknd evolution as an artist while maintaining the distinctive sound that made him famous.\n\nThe lead single Blinding Lights 2 has already spent 12 weeks at the top of the charts, and critics are calling it a contender for Album of the Year. The accompanying visual album has also been praised for its innovative storytelling and stunning cinematography.\n\nThe Weeknd will embark on a world tour starting next month, with dates scheduled across North America, Europe, and Asia.',
    'entertainment',
    NOW() - INTERVAL 8 HOUR
),
(
    'Oscar Nominations Announced - Surprises and Snubs',
    'The Academy has announced its nominations for the 96th Academy Awards, and as expected, there are plenty of surprises and controversies. Several films that were expected to dominate had a muted showing, while unexpected contenders emerged in major categories.\n\nLeading the nominations is a historical drama that took 13 nominations including Best Picture and Best Director. However, several critically acclaimed performances were overlooked, sparking debates among film critics and fans alike.\n\nIn the acting categories, we see a mix of first-time nominees and established veterans. The Best Actress category is particularly strong, featuring several powerhouse performances that have been praised throughout awards season.\n\nThe ceremony will take place on March 10th at the Dolby Theatre in Hollywood, hosted by a surprise selection that has generated significant buzz. Film enthusiasts around the world are already making their Oscar ballot predictions.',
    'entertainment',
    NOW() - INTERVAL 1 DAY
),
(
    'Vinyl Records See Massive Resurgence in Popularity',
    'Music fans are going retro as vinyl record sales have surged to levels not seen since the 1980s. Streaming services may dominate how we consume music today, but physical media is making an impressive comeback.\n\nAccording to industry reports, vinyl sales increased by 20% in the past year alone. Collectors and music enthusiasts cite the tactile experience, superior sound quality, and album artwork as reasons for the formats appeal. Major artists are releasing special vinyl editions, including colored vinyl and limited pressings that become instant collector items.\n\nIndependent record stores have seen a renaissance, with many reporting their best sales in decades. These stores have become community hubs where fans can discover new music, attend in-store performances, and connect with fellow enthusiasts.\n\nThe trend shows no signs of slowing down, with younger generations embracing vinyl alongside established collectors. Music experts suggest that the vinyl revival reflects a broader desire for tangible, authentic experiences in our increasingly digital world.',
    'entertainment',
    NOW() - INTERVAL 2 DAY
),
(
    'Tennis Star Announces Retirement After Legendary Career',
    'One of the most decorated tennis players in history has announced plans to retire at the end of the season. The 38-year-old, who has won 24 Grand Slam titles, leaves behind a legacy that will be difficult to match.\n\nIn an emotional press conference, the player reflected on a career that spanned over two decades, citing the physical demands of the sport as the primary reason for the decision. No longer able to compete at the highest level, the player expressed gratitude for the opportunity to have played the sport they love.\n\nFellow players and tennis officials paid tribute to the retiring star, highlighting their sportsmanship, dedication, and contributions to the sport. The player has been involved in numerous charitable initiatives and will continue this work in retirement.\n\nThe final tournament appearance will be at the ATP Finals in November, where fans from around the world will gather to say goodbye to a true legend of the game.',
    'sport',
    NOW() - INTERVAL 3 DAY
);

-- Note: To run this SQL file, use:
-- mysql -u root -p cms_db < sample_data.sql
-- Or import it through phpMyAdmin or your database management tool