#!/usr/bin/env bash
set -euo pipefail

OUT=/usr/local/share/udo-audio
BASE_VOICE=en-us
TMP=$(mktemp -d)
trap 'rm -rf "$TMP"' EXIT
mkdir -p "$OUT"

# Verify that the installed local eSpeak-NG package provides three distinct
# timbre profiles for this level's base accent. Fail the image build if not.
for profile in f2 m3 f4; do
  probe="$TMP/voice-profile-${profile}.wav"
  espeak-ng -v "${BASE_VOICE}+${profile}" -s 126 -p 55 -a 175 -w "$probe" "Voice profile check."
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
    espeak-ng -v "$voice" -s 126 -p "$pitch" -a 175 -g 3 -w "$wav" "$text"
    printf "file '%s'\n" "$wav" >> "$list"
    silence="$TMP/silence_$n.wav"
    ffmpeg -y -loglevel error -f lavfi -i anullsrc=r=22050:cl=mono -t 0.42 -c:a pcm_s16le "$silence"
    printf "file '%s'\n" "$silence" >> "$list"
  done
  ffmpeg -y -loglevel error -f concat -safe 0 -i "$list" -c:a libmp3lame -b:a 48k -ar 22050 -ac 1 "$OUT/$filename.mp3"
}

make_dialogue udo_a1_u01_dialogue <<'DIALOGUE'
A|Hello! I'm Sara. What's your name?
B|Hi, Sara. My name is Tom. Nice to meet you.
A|Nice to meet you, too. Where are you from?
B|I'm from Canada. And you?
A|I'm from Colombia. I'm a student.
B|I'm a teacher. How do you spell your name?
A|S. A. R. A.
DIALOGUE

make_dialogue udo_a1_u02_dialogue <<'DIALOGUE'
A|Is this your family, Daniel?
B|Yes. This is my mother, Rosa, and this is my father, Luis.
A|Do you have brothers or sisters?
B|I have one brother and two sisters. My brother is twenty.
A|And who is this man?
B|He is my grandfather. He is seventy years old.
DIALOGUE

make_dialogue udo_a1_u03_dialogue <<'DIALOGUE'
A|What time do you get up, Mia?
B|I get up at six thirty. I have breakfast at seven. I start work at eight.
A|Do you work on Saturday?
B|No, I don't. I study English on Saturday.
A|Does your brother work?
B|Yes, he does. He works in a hotel.
DIALOGUE

make_dialogue udo_a1_u04_dialogue <<'DIALOGUE'
A|Hello. Can I help you?
B|Yes, can I have a coffee and a cheese sandwich, please?
A|Anything else?
B|A glass of water, please. How much is it?
A|It's seven dollars fifty.
B|Here you are.
A|Thank you.
DIALOGUE

make_dialogue udo_a1_u05_dialogue <<'DIALOGUE'
A|Excuse me. Is there a library near here?
B|Yes. Go straight on this street. Turn left at the corner. The library is next to the bank.
A|Thank you. Is there a supermarket too?
B|Yes, there is. It's between the park and the station.
DIALOGUE

make_dialogue udo_a1_u06_dialogue <<'DIALOGUE'
A|What do you do in your free time, Alex?
B|I like playing football and listening to music. I can't sing, but I can dance.
A|Do you want to watch a movie on Saturday?
B|Yes, great! What time?
A|At seven o'clock.
DIALOGUE

make_dialogue udo_a1_achievement_phone_call <<'DIALOGUE'
A|Hello, Carla? It's Jon.
B|Hi, Jon!
A|Do you want to meet on Saturday?
B|Yes! What time?
A|At half past ten at Café Sol. It's next to the library.
B|OK. Can I bring my sister?
A|Yes, of course. A coffee is three dollars.
B|Great. See you on Saturday.
DIALOGUE

echo "udo-audio: generated six unit dialogues and the A1 achievement-test phone call"
