#!/usr/bin/env bash
set -euo pipefail

OUT=/usr/local/share/udo-audio
BASE_VOICE=en-gb
TMP=$(mktemp -d)
trap 'rm -rf "$TMP"' EXIT
mkdir -p "$OUT"

# Verify that the installed local eSpeak-NG package provides three distinct
# timbre profiles for this level's base accent. Fail the image build if not.
for profile in f2 m3 f4; do
  probe="$TMP/voice-profile-${profile}.wav"
  espeak-ng -v "${BASE_VOICE}+${profile}" -s 156 -p 55 -a 175 -w "$probe" "Voice profile check."
  test -s "$probe"
done
cmp -s "$TMP/voice-profile-f2.wav" "$TMP/voice-profile-m3.wav" && {
  echo "eSpeak-NG f2 and m3 profiles are identical for $BASE_VOICE" >&2
  exit 1
}
cmp -s "$TMP/voice-profile-f2.wav" "$TMP/voice-profile-f4.wav" && {
  echo "eSpeak-NG f2 and f4 profiles are identical for $BASE_VOICE" >&2
  exit 1
}
cmp -s "$TMP/voice-profile-m3.wav" "$TMP/voice-profile-f4.wav" && {
  echo "eSpeak-NG m3 and f4 profiles are identical for $BASE_VOICE" >&2
  exit 1
}


make_dialogue() {
  filename="$1"
  list="$TMP/$filename.txt"
  : > "$list"
  n=0
  while IFS='|' read -r speaker text; do
    [ -z "$speaker" ] && continue
    n=$((n + 1))
    case "$speaker" in
      A) voice="${BASE_VOICE}+f2"; pitch=58 ;;
      B) voice="${BASE_VOICE}+m3"; pitch=52 ;;
      C) voice="${BASE_VOICE}+f4"; pitch=55 ;;
      *) echo "Unknown speaker '$speaker' in $filename" >&2; return 1 ;;
    esac
    wav="$TMP/$filename"_"$n.wav"
    espeak-ng -v "$voice" -s 156 -p "$pitch" -a 175 -g 3 -w "$wav" "$text"
    printf "file '%s'\n" "$wav" >> "$list"
    silence="$TMP/silence_$n.wav"
    ffmpeg -y -loglevel error -f lavfi -i anullsrc=r=22050:cl=mono -t 0.35 -c:a pcm_s16le "$silence"
    printf "file '%s'\n" "$silence" >> "$list"
  done
  ffmpeg -y -loglevel error -f concat -safe 0 -i "$list" -c:a libmp3lame -b:a 64k -ar 22050 -ac 1 "$OUT/$filename.mp3"
}

make_dialogue udo_b2_u19_dialogue <<'DIALOGUE'
A|Welcome to Greenfield Eco Park. You enter through the main gate at the bottom of the map.
A|Straight ahead, the visitor centre is the large building on the left of the path.
A|The recycling workshop is opposite the visitor centre, on the right.
A|Behind the workshop there is a vegetable garden, and next to the garden you will find the cafe, which uses only local food.
A|If you continue to the end of the path, you will reach the lake.
A|Our solar panels are in the field in the top right corner, beyond the cafe.
A|Please do not walk across that field; it is a protected area for wildlife.
DIALOGUE

make_dialogue udo_b2_u20_dialogue <<'DIALOGUE'
A|Daniel didn't come to the meeting this morning. That's strange.
B|He must have forgotten. He was very busy last week.
A|I don't think so. He can't have forgotten; he wrote it in his diary on Friday.
B|Then he might have been stuck in traffic. The main road was closed after the accident.
A|Maybe he went to see a customer. Let's check his email.
B|Look. He says he has a fever and is working from home.
A|He must have caught it from his daughter.
DIALOGUE

make_dialogue udo_b2_u21_dialogue <<'DIALOGUE'
A|Today I'd like to talk about how artificial intelligence is used in hospitals.
A|Computer systems are trained on thousands of medical scans, so they learn to recognise early signs of disease.
A|In one study, a system detected tumours in nine out of ten cases.
A|Doctors are being helped to write reports faster, which gives them more time with patients.
A|It is believed that these tools work best when a doctor checks every result.
A|Finally, patient privacy must be protected because scans contain personal information.
DIALOGUE

make_dialogue udo_b2_u22_dialogue <<'DIALOGUE'
A|Have you decided what to include in our sleep project?
B|I suggest starting with teenagers. Many avoid going to bed before midnight.
A|The survey says most keep using their phones in bed.
B|A lot of students manage to sleep only five hours on school days.
A|Should we interview a doctor? I'd like to ask about the immune system.
B|Yes, but I can't afford to spend too much time on it. Let's choose between the doctor and the school nurse.
A|The nurse is easier to reach. I'll try calling her tomorrow.
B|Perfect. I'll remember to prepare the questions tonight.
A|Would you mind closing the window? It's getting cold.
DIALOGUE

make_dialogue udo_b2_u23_dialogue <<'DIALOGUE'
A|Good morning, Riverside College. How can I help?
B|I'd like to enrol on the evening course in digital skills.
A|Can I take your surname?
B|It's Mendes. M E N D E S.
A|The classes are on Thursday evenings, from six to eight o'clock.
B|How much is the course?
A|The standard fee is ninety pounds, but students pay only seventy-five.
B|Are you a student? Yes, I study at the university.
A|Then it's seventy-five pounds. You can pay by card at the first lesson.
DIALOGUE

make_dialogue udo_b2_u24_dialogue <<'DIALOGUE'
A|Welcome to the Old Harbour Heritage Walk. We meet in front of the clock tower, not at the museum, and leave at ten o'clock.
A|The walk lasts two hours. The ticket costs twelve euros, and children under ten travel free.
A|We stop at the old fish market, where one of the oldest families in town tells the story of the harbour.
A|There is a cafe on the way, but do bring a hat; there is not much shade.
A|Please remember that this is an authentic working harbour, so keep away from the boats.
DIALOGUE

make_dialogue udo_b2_achievement_map <<'DIALOGUE'
A|Welcome to Northbridge Language Centre. Let me show you around the ground floor.
A|You are standing at the main entrance at the bottom of the plan. Reception is on your left as you come in.
A|The cafeteria is on the right, opposite reception.
A|Go straight along the corridor. The library is at the end, facing you.
A|Halfway along the corridor, on the left, you will find the computer room.
A|Opposite it, on the right, there is the quiet study room. Please do not use phones there.
A|Classes start at nine, and the cafeteria closes at three.
DIALOGUE

make_dialogue udo_b2_achievement_gardens <<'DIALOGUE'
A|Today I want to look at community gardens in cities.
A|They became popular in the nineteen seventies, and research shows that residents who join a garden eat more vegetables.
A|In several neighbourhoods, crime has also fallen.
A|However, the main difficulty is keeping the land, because it is often sold for building.
A|It is estimated that one in three projects closes within five years.
A|Next week we will discuss how councils can protect these sites.
DIALOGUE

echo "udo-audio: generated six B2 unit dialogues and two B2 achievement listening audios"
