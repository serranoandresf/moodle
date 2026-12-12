#!/usr/bin/env bash
set -euo pipefail

OUT=/usr/local/share/udo-audio
TMP=$(mktemp -d)
trap 'rm -rf "$TMP"' EXIT
mkdir -p "$OUT"

make_dialogue() {
  filename="$1"
  list="$TMP/$filename.txt"
  : > "$list"
  n=0
  while IFS='|' read -r speaker text; do
    [ -z "$speaker" ] && continue
    n=$((n + 1))
    if [ "$speaker" = "A" ]; then pitch=68; else pitch=44; fi
    wav="$TMP/$filename"_"$n.wav"
    espeak-ng -v en-us -s 148 -p "$pitch" -a 175 -g 3 -w "$wav" "$text"
    printf "file '%s'\n" "$wav" >> "$list"
    silence="$TMP/silence_$n.wav"
    ffmpeg -y -loglevel error -f lavfi -i anullsrc=r=22050:cl=mono -t 0.35 -c:a pcm_s16le "$silence"
    printf "file '%s'\n" "$silence" >> "$list"
  done
  ffmpeg -y -loglevel error -f concat -safe 0 -i "$list" -c:a libmp3lame -b:a 64k -ar 22050 -ac 1 "$OUT/$filename.mp3"
}

make_dialogue udo_b1_u13_dialogue <<'DIALOGUE'
A|Good morning, Greenfield Language Centre. How can I help you?
B|I'd like to join the evening writing course. I have studied English for three years, but I haven't written many essays yet.
A|Can I take your surname?
B|It's Ortega. O R T E G A.
A|The course is on Tuesday evenings at half past six. It starts on the twelfth of October.
B|How much is it?
A|One hundred and eighty pounds for ten weeks.
B|I'll pay on the first day, thank you.
DIALOGUE

make_dialogue udo_b1_u14_dialogue <<'DIALOGUE'
A|Today I'd like to tell you about my childhood in a small fishing village on the coast.
A|When I was a child, I used to get up very early because my father worked on a boat.
A|Every morning my mother used to make fresh bread while we were washing our faces.
A|After school we didn't use to watch television. There was only one in the whole village, in the cafe.
A|Instead, we played football on the beach.
A|One evening, while we were playing, a storm came suddenly, and everybody ran home.
A|My grandmother still lives there, and I visit her every summer.
DIALOGUE

make_dialogue udo_b1_u15_dialogue <<'DIALOGUE'
A|My phone keeps switching off. The battery is at five per cent.
B|If you plug it in for an hour, it will probably work.
A|I did that yesterday, but it died again.
B|You may need a new battery. If it's still under guarantee, the shop will fix it for free.
A|I bought it eight months ago. I'll take it to the shop tomorrow, unless it rains heavily.
DIALOGUE

make_dialogue udo_b1_u16_dialogue <<'DIALOGUE'
A|What would you do if you were the mayor?
B|I would build more bike lanes. If people could cycle safely, they wouldn't need cars.
A|I would ban cars in the city centre on Sundays.
B|That might be difficult. Shop owners would complain.
A|But the air would be cleaner, and families would have more space to walk.
B|Let's use both ideas. We can start the talk with the bike lanes.
DIALOGUE

make_dialogue udo_b1_u17_dialogue <<'DIALOGUE'
A|Today I'll explain how glass is recycled.
A|First, bottles are collected from recycling points around the city.
A|Then they are taken to a factory, where they are sorted by colour.
A|Next, the bottles are washed and crushed into small pieces.
A|After that, the pieces are melted in a very hot oven.
A|Finally, the melted glass is shaped into new bottles, which are sent back to the shops.
A|This process can be repeated many times, and it saves a lot of energy.
DIALOGUE

make_dialogue udo_b1_u18_dialogue <<'DIALOGUE'
A|The mayor said that the new youth centre would open in March.
B|We needed people to teach music and help with homework.
A|The building was still empty last month.
B|Now the council has given a small grant. We will meet there on Saturday.
A|Who will use the centre?
B|Families and young people who live in the neighbourhood.
DIALOGUE

make_dialogue udo_b1_achievement_volunteer <<'DIALOGUE'
A|Hello, City Volunteers. How can I help you?
B|Hi, I'd like to join the beach clean-up.
A|Great. Can I have your first name, please?
B|It's Camila. That's C A M I L A.
A|And which day can you come?
B|I came on Sunday last year, but this time I can only come on Saturday.
A|That's fine. It starts at eight in the morning. Please bring your own gloves and a bottle of water.
A|The charity will give you a sandwich.
DIALOGUE

make_dialogue udo_b1_achievement_bus <<'DIALOGUE'
A|Good evening, everyone. I'd like to explain the changes to our bus service.
A|The old bus used to stop at the market, but the new route was introduced in January.
A|If you live near the park, you will wait only ten minutes.
A|The buses are cleaned every night, and tickets are sold on the app.
DIALOGUE

echo "udo-audio: generated six B1 unit dialogues and two B1 achievement listening audios"
