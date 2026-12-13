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
  espeak-ng -v "${BASE_VOICE}+${profile}" -s 136 -p 55 -a 175 -w "$probe" "Voice profile check."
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
    espeak-ng -v "$voice" -s 136 -p "$pitch" -a 175 -g 3 -w "$wav" "$text"
    printf "file '%s'\n" "$wav" >> "$list"
    silence="$TMP/silence_$n.wav"
    ffmpeg -y -loglevel error -f lavfi -i anullsrc=r=22050:cl=mono -t 0.38 -c:a pcm_s16le "$silence"
    printf "file '%s'\n" "$silence" >> "$list"
  done
  ffmpeg -y -loglevel error -f concat -safe 0 -i "$list" -c:a libmp3lame -b:a 64k -ar 22050 -ac 1 "$OUT/$filename.mp3"
}

make_dialogue udo_a2_u07_dialogue <<'DIALOGUE'
A|How was your weekend, Lucy?
B|It was great! On Saturday I visited my grandmother. We cooked together.
A|Nice. And on Sunday?
B|I went to the beach with two friends. We swam and ate fish. The water was cold, but we enjoyed it.
A|Did you take photos?
B|Yes, I took a lot. I bought a hat too.
DIALOGUE

make_dialogue udo_a2_u08_dialogue <<'DIALOGUE'
A|Hi, Tom. What are you doing on Saturday?
B|I'm going to visit my cousin in Leeds. I'm leaving at nine in the morning.
A|What's the weather going to be like?
B|The forecast says cloudy, but it won't rain.
A|Great. Can I come with you?
B|Of course! The train ticket costs eighteen pounds.
DIALOGUE

make_dialogue udo_a2_u09_dialogue <<'DIALOGUE'
A|Good evening. Do you have a reservation?
B|Yes, my name is Reyes. R-E-Y-E-S.
A|A double room for three nights. It is eighty-five pounds per night.
B|Is breakfast early?
A|It's from seven to ten. We are the nearest hotel to the station, five minutes on foot.
B|Perfect, thank you.
DIALOGUE

make_dialogue udo_a2_u10_dialogue <<'DIALOGUE'
A|Good morning, Sunrise Clinic.
B|I'd like an appointment, please. I have a headache and a fever.
A|Can you come at three thirty on Tuesday?
B|Tuesday is difficult. Can I come on Wednesday?
A|Yes, at ten fifteen. What's your name?
B|Mark Hill. H-I-L-L.
A|You should drink water and rest before the visit.
DIALOGUE

make_dialogue udo_a2_u11_dialogue <<'DIALOGUE'
A|What do you do now?
B|I work as a sales assistant in a shop. I usually start at nine.
A|Do you work full-time?
B|Yes, I do. This month I'm learning a new computer system.
A|Why do you want this job?
B|I like helping customers, and I have three years of experience.
DIALOGUE

make_dialogue udo_a2_u12_dialogue <<'DIALOGUE'
A|Have you ever been to Mexico?
B|No, I haven't. But I've been to Peru twice.
A|Really? Have you ever tried ceviche?
B|Yes, I have. I tried it in Lima in 2022. It was delicious.
A|I've never eaten it. I'd like to try it one day.
DIALOGUE

make_dialogue udo_a2_achievement_travel_booking <<'DIALOGUE'
A|Good morning, City Travel. How can I help?
B|I'd like to book a trip to London next month.
A|Which day would you like to travel?
B|Friday the fourteenth, please.
A|The train leaves at ten twenty. Would you like a return ticket?
B|Yes, please. How much is it?
A|It's forty-eight pounds.
B|Is there a student discount?
A|Yes, we offer ten percent.
DIALOGUE

echo "udo-audio: generated six A2 unit dialogues and the A2 achievement-test travel booking"
