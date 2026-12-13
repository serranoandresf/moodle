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
  espeak-ng -v "${BASE_VOICE}+${profile}" -s 165 -p 55 -a 175 -w "$probe" "Voice profile check."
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
    espeak-ng -v "$voice" -s 165 -p "$pitch" -a 175 -g 3 -w "$wav" "$text"
    printf "file '%s'\n" "$wav" >> "$list"
    silence="$TMP/silence_$n.wav"
    ffmpeg -y -loglevel error -f lavfi -i anullsrc=r=22050:cl=mono -t 0.30 -c:a pcm_s16le "$silence"
    printf "file '%s'\n" "$silence" >> "$list"
  done
  ffmpeg -y -loglevel error -f concat -safe 0 -i "$list" -c:a libmp3lame -b:a 64k -ar 22050 -ac 1 "$OUT/$filename.mp3"
}

make_dialogue udo_c2_u31_dialogue <<'DIALOGUE'
A|The final exhibition was absolutely extraordinary.
B|I agree about the sculpture, although some of the paintings felt sentimental rather than genuinely moving.
A|The portrait of the old sailor was particularly poignant.
B|Yes. It conveyed a whole life without looking sentimental.
A|The artist is clearly self-assured, but never arrogant.
DIALOGUE

make_dialogue udo_c2_u32_dialogue <<'DIALOGUE'
A|The problems in the survey may be only the tip of the iceberg.
B|True. Online support is a double-edged sword. It can connect people, but it can also intensify comparison.
A|We tried a peer-support group, but attendance dropped after the first week.
B|Then we may be back to square one. It takes trial and error to find a format that works.
A|The programme needs some give and take between students and staff.
DIALOGUE

make_dialogue udo_c2_u33_dialogue <<'DIALOGUE'
A|My grandfather called this his slightly eventful journey. He had crossed three borders during a war.
B|Slightly eventful? That's quite an understatement.
A|He never liked to dramatise things. He would say, well, at least the weather was pleasant, even after describing a bombing.
B|So humour was his way of coping.
A|Perhaps. But he also used euphemisms. When a neighbour died, he said the man had gone to a better place.
DIALOGUE

make_dialogue udo_c2_u34_dialogue <<'DIALOGUE'
A|We are here not merely to defend a policy, but to examine its consequences.
A|We need evidence, we need courage, and we need a willingness to change our minds.
B|Is a university successful simply because its buildings are modern?
A|Surely not. Only when students are challenged, supported and heard does learning become meaningful.
A|Our task is not to preserve every tradition, but to preserve what is worth passing on.
DIALOGUE

make_dialogue udo_c2_u35_dialogue <<'DIALOGUE'
A|Tourism provides employment, but the benefits are not distributed evenly.
B|True. In some destinations, rents have risen faster than local wages.
A|Yet a visitor levy could fund public transport and conservation.
B|Provided that the money is ring-fenced and its use is transparent.
A|So the issue is not whether tourism should stop, but how it should be managed.
DIALOGUE

make_dialogue udo_c2_u36_dialogue <<'DIALOGUE'
A|The study examined the effects of low-emission zones across twelve metropolitan areas.
A|Using a longitudinal dataset collected between 2012 and 2022, the researchers compared particulate levels before and after implementation.
A|The results indicate a statistically significant decline in central districts, although the confidence interval was wider in cities with limited monitoring equipment.
A|The authors acknowledge that changes in public transport use may have contributed to the observed effect.
A|Further research is required before causal claims can be made.
DIALOGUE

make_dialogue udo_c2_achievement_train <<'DIALOGUE'
A|I reached the platform just as the train left. I had the most wonderful timing, didn't I?
B|Oh, brilliant. Did you manage to speak to the station manager?
A|Yes. She said the next service would be delayed by forty minutes, but she could not guarantee a seat.
B|And what did you decide?
A|I asked whether I could use the same ticket on the express service.
B|Was that allowed?
A|It was, provided I paid a small supplement. At least something went right.
DIALOGUE

make_dialogue udo_c2_achievement_panel <<'DIALOGUE'
A|The review panel has completed its assessment of the proposal. All participants completed a confidential questionnaire.
B|And what is the recommendation?
A|They advise that the proposal be revised before publication.
B|On what grounds?
A|The evidence is promising, but the sample is too narrow and the methodology needs to be clarified.
B|Did they reject the project?
A|No. They recommended a further study and an independent review.
B|That sounds sensible.
A|It is not a criticism of the whole project; it is a request for stronger evidence.
DIALOGUE

echo "udo-audio: generated six C2 unit dialogues and two C2 achievement listening audios"
