read -p $' Enter "y" to delete development branch & recreate it from master: ' CONT
if [ "$CONT" = "y" ]; then
  git checkout master
  git branch -d staging #delete locally
  git push origin --delete staging #delete remotely
  git pull origin master
  git checkout -b staging
  git push origin staging
else
  echo "Cancelled!";
fi
